<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\PaystackTransaction;
use App\Services\PaystackService;
use App\Services\PaymentAllocationService;
use Illuminate\Http\Request;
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
    public function initiatePayment(Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        if (!$tenant) {
            return redirect()->route('auth.tenant.login')
                ->with('error', 'Please log in to continue.');
        }

        $validated = $request->validate([
            'invoice' => 'required|integer|exists:invoices,id',
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string|in:KES,kes',
        ]);

        $invoice = Invoice::findOrFail($validated['invoice']);
        if ($tenant->id !== $invoice->tenant_id) {
            abort(403, 'Unauthorized action.');
        }

        $tenant = Tenant::findOrFail($invoice->tenant_id);
        $amount = (float) $validated['amount'];
        $currency = $validated['currency'];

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

        if ($verification && strtolower($verification['status']) === 'success') {
            $this->processSuccessPayment($transaction, $verification);

            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'Payment processed successfully! Your receipt and ledger have been updated.');
        } else {
            $transaction->update(['status' => 'failed']);

            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Paystack payment verification failed or transaction was abandoned.');
        }
    }

    /**
     * Instant Webhook Notification from Paystack
     */
    public function webhook(Request $request)
    {
        $signature = $request->header('x-paystack-signature');
        $secret = config('services.paystack.secret_key') ?: '';

        if (!$signature || $signature !== hash_hmac('sha512', $request->getContent(), $secret)) {
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 400);
        }

        $event = $request->input('event');
        Log::info('Paystack Webhook event: ' . $event);

        if ($event === 'charge.success') {
            $data = $request->input('data');
            $reference = $data['reference'] ?? null;

            if ($reference) {
                $transaction = PaystackTransaction::where('reference', $reference)->first();
                if ($transaction && $transaction->status === 'pending') {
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
        $transaction->update(['status' => 'completed']);

        $tenant = Tenant::find($transaction->tenant_id);
        $invoice = Invoice::find($transaction->invoice_id);
        
        $method = $data['channel'] ?? 'Paystack';
        
        $this->allocationService->allocate(
            $tenant,
            (float) $transaction->amount,
            $method,
            $transaction->reference,
            $invoice
        );
    }
}
