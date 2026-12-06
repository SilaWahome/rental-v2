<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Disbursement;
use App\Models\Invoice;
use App\Models\IotechTransaction;
use App\Models\Tenant;
use App\Services\IotechService;
use App\Services\PaymentAllocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class IotechController extends Controller
{
    public function __construct(
        protected IotechService $iotech,
        protected PaymentAllocationService $allocationService
    ) {}

    /**
     * Tenant initiates Mobile Money / Card payment from Tenant Portal.
     */
    public function initiatePayment(Invoice $invoice, Request $request)
    {
        $tenant = Auth::guard('tenant')->user();
        if (!$tenant) {
            return redirect()->route('auth.tenant.login')->with('error', 'Please log in to continue.');
        }

        if ($tenant->id !== $invoice->tenant_id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:500',
            'phone' => 'nullable|string|max:30',
            'category' => 'nullable|in:MobileMoney,Card',
        ]);

        return $this->startInvoiceCollection(
            $invoice,
            $tenant,
            (float) $validated['amount'],
            (string) ($validated['phone'] ?: $tenant->phone),
            (string) ($validated['category'] ?? 'MobileMoney'),
            'tenant'
        );
    }

    /**
     * Admin / Landlord prompts tenant's Mobile Money for an invoice.
     */
    public function promptTenantPayment(Invoice $invoice, Request $request)
    {
        $user = Auth::guard('web')->user();
        if (!$user || !($user->isSuperAdmin() || $user->isAdmin() || $user->isStaff())) {
            abort(403, 'Unauthorized action.');
        }

        $tenant = $invoice->tenant;
        if (!$tenant || empty($tenant->phone)) {
            return back()->with('error', 'Tenant does not have a phone number configured.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:500',
        ]);

        return $this->startInvoiceCollection(
            $invoice,
            $tenant,
            (float) $validated['amount'],
            (string) $tenant->phone,
            'MobileMoney',
            'admin_prompt'
        );
    }

    protected function startInvoiceCollection(
        Invoice $invoice,
        Tenant $tenant,
        float $amount,
        string $phone,
        string $category,
        string $initiatedBy
    ) {
        $feeRate = (float) config('services.iotech.platform_fee_rate', 0.10);
        $platformFee = round($amount * $feeRate, 2);
        $netAmount = round($amount - $platformFee, 2);
        $reference = 'IOT-' . $invoice->id . '-' . Str::upper(Str::random(8));

        $tx = IotechTransaction::create([
            'reference' => $reference,
            'client_id' => $invoice->client_id ?? $tenant->client_id,
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoice->id,
            'payer_phone' => $phone,
            'payer_name' => trim("{$tenant->first_name} {$tenant->last_name}"),
            'category' => $category,
            'gross_amount' => $amount,
            'platform_fee' => $platformFee,
            'net_amount' => $netAmount,
            'currency' => 'UGX',
            'status' => 'pending',
            'initiated_by' => $initiatedBy,
        ]);

        $res = $this->iotech->initializeCollection([
            'amount' => $amount,
            'currency' => 'UGX',
            'reference' => $reference,
            'category' => $category,
            'phone' => $phone,
            'email' => $tenant->email,
            'name' => $tx->payer_name,
            'note' => "Rent Invoice #{$invoice->id}",
        ]);

        if (!$res['success']) {
            $tx->update(['status' => 'failed']);
            return back()->with('error', $res['message'] ?? 'Unable to initiate ioTec payment.');
        }

        $tx->update([
            'iotech_transaction_id' => $res['transaction_id'] ?? null,
            'raw_response' => $res['raw'] ?? null,
        ]);

        if ($initiatedBy === 'admin_prompt') {
            return back()->with('success', "Mobile Money payment prompt sent to {$phone} (Ref: {$reference}).");
        }

        if ($category === 'Card' && !empty($res['authorization_url'])) {
            return redirect()->away($res['authorization_url']);
        }

        return redirect()->route('iotech.callback', ['reference' => $reference])
            ->with('info', 'Payment prompt sent to your phone. Verifying status...');
    }

    /**
     * Redirect / verification callback.
     */
    public function callback(Request $request)
    {
        $reference = (string) ($request->query('reference') ?: $request->query('externalId', ''));
        if ($reference === '') {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Missing ioTec payment reference.');
        }

        $tx = IotechTransaction::where('reference', $reference)->first();
        if (!$tx) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('error', 'Transaction not found.');
        }

        if ($tx->status === 'completed') {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'Payment already verified and allocated.');
        }

        $txId = $tx->iotech_transaction_id;
        if (!$txId) {
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('warning', 'Payment is pending confirmation on your phone.');
        }

        $verification = $this->iotech->verifyCollection($txId);
        if ($verification['success']) {
            $this->completeCollection($tx, $verification['data'] ?? []);
            return redirect()->route('filament.tenant.pages.dashboard')
                ->with('success', 'ioTec payment confirmed! Your ledger has been updated.');
        }

        return redirect()->route('filament.tenant.pages.dashboard')
            ->with('warning', 'Payment is still processing. It will update automatically once confirmed.');
    }

    /**
     * ioTec Webhook for both Collections and Disbursements.
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        Log::info('ioTec Webhook received', $payload);

        $externalId = (string) ($payload['externalId'] ?? '');
        $transactionId = (string) ($payload['id'] ?? '');
        $status = strtolower((string) ($payload['status'] ?? ''));

        if ($externalId === '') {
            return response()->json(['received' => false, 'error' => 'Missing externalId'], 400);
        }

        $successStatuses = ['success', 'successful', 'completed'];
        $failedStatuses = ['failed', 'rejected', 'cancelled', 'expired'];

        // 1. Check Collection Transaction
        $tx = IotechTransaction::where('reference', $externalId)->first();
        if ($tx) {
            if ($transactionId !== '' && !$tx->iotech_transaction_id) {
                $tx->update(['iotech_transaction_id' => $transactionId]);
            }

            if (in_array($status, $successStatuses, true)) {
                $this->completeCollection($tx, $payload);
            } elseif (in_array($status, $failedStatuses, true) && $tx->status === 'pending') {
                $tx->update(['status' => 'failed', 'raw_response' => $payload]);
            }

            return response()->json(['received' => true, 'type' => 'collection']);
        }

        // 2. Check Disbursement Transaction
        $disbursement = Disbursement::where('reference', $externalId)->first();
        if ($disbursement) {
            if (in_array($status, $successStatuses, true) && $disbursement->status !== 'completed') {
                $disbursement->update([
                    'status' => 'completed',
                    'iotech_transaction_id' => $transactionId ?: $disbursement->iotech_transaction_id,
                    'raw_response' => $payload,
                ]);
            } elseif (in_array($status, $failedStatuses, true) && $disbursement->status === 'pending') {
                $disbursement->update([
                    'status' => 'failed',
                    'raw_response' => $payload,
                ]);
            }

            return response()->json(['received' => true, 'type' => 'disbursement']);
        }

        return response()->json(['received' => true, 'note' => 'Unmatched reference']);
    }

    protected function completeCollection(IotechTransaction $tx, array $payload): void
    {
        DB::transaction(function () use ($tx, $payload) {
            $locked = IotechTransaction::whereKey($tx->id)->lockForUpdate()->first();
            if (!$locked || $locked->status === 'completed') {
                return;
            }

            $locked->update([
                'status' => 'completed',
                'raw_response' => $payload ?: $locked->raw_response,
            ]);

            if ($locked->booking_id) {
                Booking::whereKey($locked->booking_id)->update(['payment_status' => 'paid', 'status' => 'confirmed']);
                return;
            }

            if ($locked->tenant_id) {
                $tenant = Tenant::find($locked->tenant_id);
                $invoice = $locked->invoice_id ? Invoice::find($locked->invoice_id) : null;
                if ($tenant) {
                    $this->allocationService->allocate(
                        $tenant,
                        (float) $locked->gross_amount,
                        'ioTec ' . $locked->category,
                        $locked->reference,
                        $invoice
                    );
                }
            }
        });
    }
}
