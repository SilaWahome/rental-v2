<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\PesapalTransaction;
use App\Models\Tenant;
use App\Services\PesapalService;
use App\Services\PaymentAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PesapalController extends Controller
{
    protected PesapalService $pesapalService;
    protected PaymentAllocationService $allocationService;

    public function __construct(PesapalService $pesapalService, PaymentAllocationService $allocationService)
    {
        $this->pesapalService = $pesapalService;
        $this->allocationService = $allocationService;
    }

    /**
     * Initiate PesaPal Payment Checkout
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

        $request->validate([
            'currency' => 'required|in:USD,UGX,KES',
            'amount' => 'required|numeric|min:1',
        ]);

        $currency = $request->input('currency');
        $amount = (float) $request->input('amount');

        // Generate a unique reference
        $merchantReference = 'LUXE-' . $invoice->id . '-' . time();

        // Create transaction record
        PesapalTransaction::create([
            'merchant_reference' => $merchantReference,
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice->id,
            'amount' => $amount,
            'currency' => $currency,
            'status' => 'pending',
        ]);

        // Get Access Token
        $token = $this->pesapalService->getAccessToken();
        if (!$token) {
            return redirect()->back()->with('error', 'Unable to authenticate with PesaPal. Please try again.');
        }

        // Register IPN URL
        $ipnUrl = route('pesapal.ipn');
        $ipnId = $this->pesapalService->registerIpn($token, $ipnUrl);
        if (!$ipnId) {
            return redirect()->back()->with('error', 'PesaPal IPN registration failed. Please try again.');
        }

        // Submit Order Request
        $callbackUrl = route('pesapal.callback');
        $description = "Rent Payment for Invoice ID #{$invoice->id} ({$invoice->month} {$invoice->year})";
        
        $tenantDetails = [
            'email' => $tenant->email,
            'phone' => $tenant->phone,
            'first_name' => $tenant->first_name,
            'last_name' => $tenant->last_name,
        ];

        $orderResponse = $this->pesapalService->submitOrder(
            $token,
            $ipnId,
            $merchantReference,
            $amount,
            $currency,
            $description,
            $tenantDetails,
            $callbackUrl
        );

        if (!$orderResponse || empty($orderResponse['redirect_url'])) {
            return redirect()->back()->with('error', 'Failed to generate PesaPal checkout link. Please try again.');
        }

        // Update tracking ID
        PesapalTransaction::where('merchant_reference', $merchantReference)->update([
            'pesapal_tracking_id' => $orderResponse['order_tracking_id'] ?? null
        ]);

        // Redirect user to PesaPal Payment Iframe / Page
        return redirect()->away($orderResponse['redirect_url']);
    }

    /**
     * User Redirect Callback Landing Page
     */
    public function callback(Request $request)
    {
        $trackingId = $request->query('OrderTrackingId');
        $merchantRef = $request->query('OrderMerchantReference');

        if (!$trackingId || !$merchantRef) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Invalid payment callback parameters.');
        }

        $transaction = PesapalTransaction::where('merchant_reference', $merchantRef)->first();
        if (!$transaction) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Payment transaction reference not found.');
        }

        // Check if already completed
        if ($transaction->status === 'completed') {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'Your payment is already processed successfully.');
        }

        // Fetch transaction status from PesaPal
        $token = $this->pesapalService->getAccessToken();
        if (!$token) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('warning', 'Payment is pending verification. We will update you once processed.');
        }

        $statusResponse = $this->pesapalService->getTransactionStatus($token, $trackingId);
        $statusDescription = $statusResponse['payment_status_description'] ?? '';

        if (strtolower($statusDescription) === 'completed') {
            $paidAmount = (float) ($statusResponse['amount'] ?? 0);
            $paidCurrency = strtoupper((string) ($statusResponse['currency'] ?? $transaction->currency));
            if ($paidAmount + 0.01 < (float) $transaction->amount || $paidCurrency !== strtoupper((string) $transaction->currency)) {
                Log::warning('PesaPal callback amount/currency mismatch', ['merchant_reference' => $merchantRef]);
                return redirect()->route('filament.tenant.pages.dashboard')
                    ->with('error', 'Payment amount or currency mismatch detected.');
            }

            // Process successful payment
            $this->processSuccessPayment($transaction, $statusResponse);

            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'Payment processed successfully! Your receipt and ledger have been updated.');
        } else {
            if ($transaction->status === 'pending') {
                $transaction->update(['status' => 'failed']);
            }
            
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Payment failed or was canceled. Reason: ' . ($statusDescription ?: 'Unknown'));
        }
    }

    /**
     * Instant Payment Notification (IPN) Hook
     */
    public function ipn(Request $request)
    {
        $trackingId = $request->query('OrderTrackingId');
        $merchantRef = $request->query('OrderMerchantReference');

        Log::info('PesaPal IPN hit', ['OrderTrackingId' => $trackingId, 'OrderMerchantReference' => $merchantRef]);

        if (!$trackingId || !$merchantRef) {
            return response()->json(['status' => 'error', 'message' => 'Missing parameters'], 400);
        }

        $transaction = PesapalTransaction::where('merchant_reference', $merchantRef)->first();
        if (!$transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
        }

        if ($transaction->status === 'completed') {
            return response()->json(['status' => 'success', 'message' => 'Already processed']);
        }

        $token = $this->pesapalService->getAccessToken();
        if (!$token) {
            return response()->json(['status' => 'error', 'message' => 'Auth failed'], 500);
        }

        $statusResponse = $this->pesapalService->getTransactionStatus($token, $trackingId);
        $statusDescription = $statusResponse['payment_status_description'] ?? '';

        if (strtolower($statusDescription) === 'completed') {
            $paidAmount = (float) ($statusResponse['amount'] ?? 0);
            $paidCurrency = strtoupper((string) ($statusResponse['currency'] ?? $transaction->currency));
            if ($paidAmount + 0.01 < (float) $transaction->amount || $paidCurrency !== strtoupper((string) $transaction->currency)) {
                Log::warning('PesaPal IPN amount/currency mismatch', ['merchant_reference' => $merchantRef]);
                return response()->json(['status' => 'error', 'message' => 'Amount or currency mismatch'], 400);
            }

            $this->processSuccessPayment($transaction, $statusResponse);
            return response()->json(['status' => 'success', 'message' => 'Payment processed']);
        } else {
            if ($transaction->status === 'pending') {
                $transaction->update(['status' => 'failed']);
            }
            return response()->json(['status' => 'success', 'message' => 'Payment marked failed']);
        }
    }

    /**
     * Internal Helper to execute payment completions
     */
    protected function processSuccessPayment(PesapalTransaction $transaction, array $statusResponse)
    {
        DB::transaction(function () use ($transaction, $statusResponse) {
            $locked = PesapalTransaction::whereKey($transaction->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'completed') {
                return;
            }

            $locked->update(['status' => 'completed']);

            $tenant = Tenant::find($locked->tenant_id);
            $invoice = Invoice::find($locked->invoice_id);
            if (!$tenant) {
                return;
            }

            $method = $statusResponse['payment_method'] ?? 'PesaPal';
            $ref = $locked->pesapal_tracking_id ?: $locked->merchant_reference;

            // Run the allocation engine to distribute the funds
            $this->allocationService->allocate(
                $tenant,
                (float) $locked->amount,
                $method,
                $ref,
                $invoice
            );
        });
    }
}
