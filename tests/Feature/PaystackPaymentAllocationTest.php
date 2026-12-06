<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Tenant;
use App\Models\PaystackTransaction;
use App\Models\PaymentAllocation;
use App\Services\PaystackService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class PaystackPaymentAllocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_paystack_callback_completes_transaction_and_allocates_correctly()
    {
        // 1. Create a tenant
        $tenant = Tenant::create([
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '254700000000',
            'id_number' => '87654321',
            'password' => bcrypt('password123'),
        ]);

        // 2. Create invoices
        $invoiceJan = Invoice::create([
            'tenant_id' => $tenant->id,
            'month' => '01',
            'year' => 2026,
            'amount' => 30000.00,
            'status' => 'unpaid',
        ]);

        $invoiceFeb = Invoice::create([
            'tenant_id' => $tenant->id,
            'month' => '02',
            'year' => 2026,
            'amount' => 30000.00,
            'status' => 'unpaid',
        ]);

        // 3. Create a pending Paystack transaction for KES 45,000 (settles Jan rent completely, and Feb partially)
        $transaction = PaystackTransaction::create([
            'reference' => 'PAYSTACK_REF_999',
            'tenant_id' => $tenant->id,
            'invoice_id' => $invoiceFeb->id,
            'amount' => 45000.00,
            'currency' => 'KES',
            'status' => 'pending',
        ]);

        // 4. Mock the PaystackService to return successful verification response
        $mockPaystack = Mockery::mock(PaystackService::class);
        $mockPaystack->shouldReceive('verifyTransaction')
            ->once()
            ->with('PAYSTACK_REF_999')
            ->andReturn([
                'status' => 'success',
                'amount' => 4500000, // Paystack returns cents (45000 * 100)
                'channel' => 'card',
                'reference' => 'PAYSTACK_REF_999',
            ]);

        $this->app->instance(PaystackService::class, $mockPaystack);

        // 5. Call the callback URL
        $response = $this->get(route('paystack.callback', [
            'reference' => 'PAYSTACK_REF_999'
        ]));

        // 6. Assertions
        $response->assertRedirect();
        
        // Assert transaction state updated in DB
        $transaction->refresh();
        $this->assertEquals('completed', $transaction->status);

        // Assert invoices status updated
        $invoiceJan->refresh();
        $invoiceFeb->refresh();
        $this->assertEquals('paid', $invoiceJan->status);
        $this->assertEquals('partial', $invoiceFeb->status);

        // Assert allocations created
        $janAllocation = PaymentAllocation::where('invoice_id', $invoiceJan->id)->first();
        $febAllocation = PaymentAllocation::where('invoice_id', $invoiceFeb->id)->first();

        $this->assertNotNull($janAllocation);
        $this->assertNotNull($febAllocation);

        $this->assertEquals(30000.00, $janAllocation->amount);
        $this->assertEquals('arrears', $janAllocation->type);

        $this->assertEquals(15000.00, $febAllocation->amount);
        $this->assertEquals('regular', $febAllocation->type);
    }
}
