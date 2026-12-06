<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentAllocationService
{
    /**
     * Process allocation of a payment amount.
     *
     * @param Tenant $tenant
     * @param float $totalAmountPaid
     * @param string $paymentMethod
     * @param string $reference
     * @param Invoice|null $targetInvoice The invoice the tenant intended to pay
     * @param string|null $paymentDate
     * @return void
     */
    public function allocate(
        Tenant $tenant,
        float $totalAmountPaid,
        string $paymentMethod,
        string $reference,
        ?Invoice $targetInvoice = null,
        ?string $paymentDate = null
    ) {
        DB::transaction(function () use ($tenant, $totalAmountPaid, $paymentMethod, $reference, $targetInvoice, $paymentDate) {
            $paymentDate = $paymentDate ?: now()->toDateString();
            $remainingPayment = $totalAmountPaid;

            // 1. Fetch all unpaid or partially paid invoices for this tenant, ordered oldest first
            // Note: We want to sort chronologically.
            $invoices = Invoice::where('tenant_id', $tenant->id)
                ->whereIn('status', ['unpaid', 'partial'])
                ->get()
                ->sortBy(function ($invoice) {
                    $m = $invoice->month;
                    $mVal = is_numeric($m) ? (int)$m : (int)date('m', strtotime($m ?: 'january'));
                    return ($invoice->year * 12) + $mVal;
                });

            // If we have a target invoice, let's distinguish between arrears and regular payments.
            // Arrears invoices are those older than the target invoice.
            $targetTime = null;
            if ($targetInvoice) {
                $m = $targetInvoice->month;
                $targetMVal = is_numeric($m) ? (int)$m : (int)date('m', strtotime($m ?: 'january'));
                $targetTime = ($targetInvoice->year * 12) + $targetMVal;
            }

            // Loop through outstanding invoices and allocate funds
            foreach ($invoices as $invoice) {
                if ($remainingPayment <= 0) {
                    break;
                }

                $invoicePaid = $invoice->payments()->sum('amount');
                $totalDue = $invoice->amount + ($invoice->getUtilities()?->total_amount ?? 0);
                $invoiceBalance = max(0, $totalDue - $invoicePaid);

                if ($invoiceBalance <= 0) {
                    continue;
                }

                $allocatedAmount = min($remainingPayment, $invoiceBalance);
                $remainingPayment -= $allocatedAmount;

                // Determine allocation type (arrears vs regular)
                $m = $invoice->month;
                $invoiceMVal = is_numeric($m) ? (int)$m : (int)date('m', strtotime($m ?: 'january'));
                $invoiceTime = ($invoice->year * 12) + $invoiceMVal;

                $type = 'regular';
                if ($targetTime && $invoiceTime < $targetTime) {
                    $type = 'arrears';
                }

                // Create the Payment record for this specific invoice
                $payment = Payment::create([
                    'invoice_id' => $invoice->id,
                    'tenant_id' => $tenant->id,
                    'amount' => $allocatedAmount,
                    'payment_method' => $paymentMethod,
                    'reference' => $reference,
                    'payment_date' => $paymentDate,
                ]);

                // Create the allocation ledger entry
                PaymentAllocation::create([
                    'tenant_id' => $tenant->id,
                    'payment_id' => $payment->id,
                    'invoice_id' => $invoice->id,
                    'amount' => $allocatedAmount,
                    'type' => $type,
                    'month' => $invoice->month,
                    'year' => $invoice->year,
                ]);
            }

            // 2. If there is still money left over, it's an Overpayment
            if ($remainingPayment > 0) {
                // If there's a target invoice, associate the overpayment with it, or leave invoice_id as null
                $targetMonth = $targetInvoice ? $targetInvoice->month : now()->format('F');
                $targetYear = $targetInvoice ? $targetInvoice->year : now()->year;

                // Create a Payment record without invoice_id or linked to target if needed
                // But payments table has constrained foreignKey to invoice_id, so it MUST have an invoice_id!
                // Wait! In payments table, invoice_id is constrained. Let's see:
                // $table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
                // Since it's constrained, it cannot be null!
                // Therefore, we MUST associate the overpayment Payment record with an invoice (e.g. targetInvoice or latest invoice),
                // but in our `payment_allocations` table, we can mark the type as 'overpayment'.
                // If there is no targetInvoice, we can find the most recent invoice to link the Payment record to.
                $invoiceToLink = $targetInvoice ?: Invoice::where('tenant_id', $tenant->id)->latest()->first();

                if ($invoiceToLink) {
                    $payment = Payment::create([
                        'invoice_id' => $invoiceToLink->id,
                        'tenant_id' => $tenant->id,
                        'amount' => $remainingPayment,
                        'payment_method' => $paymentMethod,
                        'reference' => $reference,
                        'payment_date' => $paymentDate,
                    ]);

                    PaymentAllocation::create([
                        'tenant_id' => $tenant->id,
                        'payment_id' => $payment->id,
                        'invoice_id' => $invoiceToLink->id,
                        'amount' => $remainingPayment,
                        'type' => 'overpayment',
                        'month' => $targetMonth,
                        'year' => $targetYear,
                    ]);
                } else {
                    // Extremely rare case: tenant has no invoices at all
                    Log::warning("No invoice found to link overpayment for tenant ID: {$tenant->id}");
                    
                    // We can still write it directly into payment_allocations with null payment_id and null invoice_id
                    PaymentAllocation::create([
                        'tenant_id' => $tenant->id,
                        'payment_id' => null,
                        'invoice_id' => null,
                        'amount' => $remainingPayment,
                        'type' => 'overpayment',
                        'month' => $targetMonth,
                        'year' => $targetYear,
                    ]);
                }
            }
        });
    }
}
