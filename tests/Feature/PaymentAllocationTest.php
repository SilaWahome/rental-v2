<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\Tenant;
use App\Services\PaymentAllocationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentAllocationTest extends TestCase
{
    use RefreshDatabase;

    protected PaymentAllocationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new PaymentAllocationService();
    }

    public function test_payment_allocation_resolves_arrears_and_overpayments_correctly()
    {
        // 1. Create a tenant
        $tenant = Tenant::create([
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'phone' => '256770000000',
            'id_number' => '12345678',
            'password' => bcrypt('password123'),
        ]);

        // 2. Create older outstanding invoices (Arrears)
        $invoiceJan = Invoice::create([
            'tenant_id' => $tenant->id,
            'month' => 'January',
            'year' => 2026,
            'amount' => 500000.00,
            'status' => 'unpaid',
        ]);

        // 3. Create target current invoice
        $invoiceFeb = Invoice::create([
            'tenant_id' => $tenant->id,
            'month' => 'February',
            'year' => 2026,
            'amount' => 500000.00,
            'status' => 'unpaid',
        ]);

        // Scenario A: Tenant pays 700,000 via PesaPal, intending to pay February
        // The allocation algorithm should:
        // - Allocate 500,000 to Jan (Arrears)
        // - Allocate remaining 200,000 to Feb (Regular)
        $this->service->allocate($tenant, 700000.00, 'PesaPal', 'REF-123', $invoiceFeb);

        // Verify Invoices
        $invoiceJan->refresh();
        $invoiceFeb->refresh();

        $this->assertEquals('paid', $invoiceJan->status);
        $this->assertEquals('partial', $invoiceFeb->status);

        // Verify Payments
        $this->assertEquals(500000.00, $invoiceJan->payments()->sum('amount'));
        $this->assertEquals(200000.00, $invoiceFeb->payments()->sum('amount'));

        // Verify Ledger Allocations
        $janAllocation = PaymentAllocation::where('invoice_id', $invoiceJan->id)->first();
        $febAllocation = PaymentAllocation::where('invoice_id', $invoiceFeb->id)->first();

        $this->assertNotNull($janAllocation);
        $this->assertNotNull($febAllocation);

        $this->assertEquals('arrears', $janAllocation->type);
        $this->assertEquals(500000.00, $janAllocation->amount);

        $this->assertEquals('regular', $febAllocation->type);
        $this->assertEquals(200000.00, $febAllocation->amount);

        // Scenario B: Tenant pays another 400,000 (completing February with 100,000 excess)
        // Expected:
        // - 300,000 allocated to February (completed)
        // - 100,000 remaining allocated as overpayment
        $this->service->allocate($tenant, 400000.00, 'PesaPal', 'REF-456', $invoiceFeb);

        $invoiceFeb->refresh();
        $this->assertEquals('paid', $invoiceFeb->status);

        // Total payments on Feb invoice should be: 200,000 (previous) + 300,000 (regular) + 100,000 (overpayment) = 600,000
        $this->assertEquals(600000.00, $invoiceFeb->payments()->sum('amount'));

        // Verify allocations
        $overpaymentAllocation = PaymentAllocation::where('invoice_id', $invoiceFeb->id)
            ->where('type', 'overpayment')
            ->first();

        $this->assertNotNull($overpaymentAllocation);
        $this->assertEquals(100000.00, $overpaymentAllocation->amount);
    }
}
