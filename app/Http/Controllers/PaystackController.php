<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\PaystackTransaction;
use App\Services\PaystackService;
use App\Services\PaymentAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PaystackController extends Controller
{
    protected PaystackService $paystackService;
    protected PaymentAllocationService $allocationService;

    public function __construct(PaystackService $paystackService, PaymentAllocationService $allocationService)
    {
        $this->paystackService = $paystackService;
        $this->allocationService = $allocationService;
    }

    /**
     * Initiate Payment & Redirect to Paystack
     */
    public function initiatePayment(Invoice $invoice, Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        if (!$tenant) {
            return redirect()->route('auth.tenant.login')
                ->with('error', 'Please log in to continue.');
        }

        if ($tenant->id !== $invoice->tenant_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string|in:KES,kes',
        ]);

        $amount = (float) $validated['amount'];
        $currency = strtoupper($validated['currency']);

        $callbackUrl = route('paystack.callback');
        $metadata = [
            'invoice_id' => $invoice->id,
            'tenant_id' => $tenant->id,
        ];

        $response = $this->paystackService->initializeTransaction(
            $tenant->email,
            $amount,
            $callbackUrl,
            $metadata
        );

        if (!$response || empty($response['authorization_url'])) {
            return redirect()->back()->with('error', 'Failed to generate Paystack checkout link. Please try again.');
        }

        PaystackTransaction::create([
            'reference' => $response['reference'],
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'currency' => 'KES',
            'status' => 'pending',
        ]);

        return redirect()->away($response['authorization_url']);
    }

    /**
     * User Redirect Callback
     */
    public function callback(Request $request)
    {
        $reference = $request->query('reference') ?: $request->query('trxref');

        if (!$reference) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Invalid Paystack callback parameters.');
        }

        $transaction = PaystackTransaction::where('reference', $reference)->first();
        if (!$transaction) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Paystack payment transaction reference not found.');
        }

        if ($transaction->status === 'completed') {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'Your payment has already been successfully processed.');
        }

        $verification = $this->paystackService->verifyTransaction($reference);

        if ($verification && strtolower($verification['status'] ?? '') === 'success') {
            $expectedMinor = (int) round((float) $transaction->amount * 100);
            $paidMinor = (int) ($verification['amount'] ?? 0);
            $paidCurrency = strtoupper((string) ($verification['currency'] ?? ''));

            if ($paidMinor < $expectedMinor || $paidCurrency !== strtoupper((string) $transaction->currency)) {
                Log::warning('Paystack callback amount/currency mismatch', [
                    'reference' => $reference,
                    'expected_minor' => $expectedMinor,
                    'paid_minor' => $paidMinor,
                    'expected_currency' => $transaction->currency,
                    'paid_currency' => $paidCurrency,
                ]);
                return redirect()->route('filament.tenant.pages.dashboard')
                    ->with('error', 'Payment amount or currency mismatch detected.');
            }

            $this->processSuccessPayment($transaction, $verification);

            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'Payment processed successfully! Your receipt and ledger have been updated.');
        } else {
            if ($transaction->status === 'pending') {
                $transaction->update(['status' => 'failed']);
            }

            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Paystack payment verification failed or transaction was abandoned.');
        }
    }

    /**
     * Instant Webhook Notification from Paystack
     */
    public function webhook(Request $request)
    {
        $signature = (string) $request->header('x-paystack-signature', '');
        $secret = (string) config('services.paystack.secret_key', '');

        if ($secret === '') {
            Log::error('Paystack webhook rejected: secret key is not configured.');
            return response()->json(['status' => 'error', 'message' => 'Webhook misconfigured'], 500);
        }

        $expectedSignature = hash_hmac('sha512', $request->getContent(), $secret);
        if ($signature === '' || !hash_equals($expectedSignature, $signature)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        $event = $request->input('event');
        Log::info('Paystack Webhook event: ' . $event);

        if ($event === 'charge.success') {
            $data = $request->input('data', []);
            $reference = $data['reference'] ?? null;

            if ($reference) {
                $transaction = PaystackTransaction::where('reference', $reference)->first();
                if ($transaction && $transaction->status === 'pending') {
                    $expectedMinor = (int) round((float) $transaction->amount * 100);
                    $paidMinor = (int) ($data['amount'] ?? 0);
                    $paidCurrency = strtoupper((string) ($data['currency'] ?? ''));

                    if ($paidMinor < $expectedMinor || $paidCurrency !== strtoupper((string) $transaction->currency)) {
                        Log::warning('Paystack webhook amount/currency mismatch', ['reference' => $reference]);
                        return response()->json(['status' => 'error', 'message' => 'Amount or currency mismatch'], 400);
                    }

                    $this->processSuccessPayment($transaction, $data);
                    return response()->json(['status' => 'success', 'message' => 'Processed charge.success']);
                }
            }
        }

        return response()->json(['status' => 'success', 'message' => 'Webhook received']);
    }

    /**
     * Process Completed Payment
     */
    protected function processSuccessPayment(PaystackTransaction $transaction, array $data)
    {
        DB::transaction(function () use ($transaction, $data) {
            $locked = PaystackTransaction::whereKey($transaction->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'completed') {
                return;
            }

            $locked->update(['status' => 'completed']);

            $tenant = Tenant::find($locked->tenant_id);
            $invoice = Invoice::find($locked->invoice_id);
            if (!$tenant) {
                return;
            }

            $method = $data['channel'] ?? 'Paystack';

            $this->allocationService->allocate(
                $tenant,
                (float) $locked->amount,
                $method,
                $locked->reference,
                $invoice
            );
        });
    }
}
