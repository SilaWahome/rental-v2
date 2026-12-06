<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iotech_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('iotech_transaction_id')->nullable()->index();
            $table->string('client_id')->nullable()->index();
            $table->foreignId('tenant_id')->nullable()->constrained('tenants')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->unsignedBigInteger('booking_id')->nullable()->index();
            $table->string('payer_phone')->nullable();
            $table->string('payer_name')->nullable();
            $table->string('category')->default('MobileMoney');
            $table->decimal('gross_amount', 14, 2);
            $table->decimal('platform_fee', 14, 2)->default(0);
            $table->decimal('net_amount', 14, 2)->default(0);
            $table->string('currency', 10)->default('UGX');
            $table->string('status')->default('pending')->index();
            $table->string('initiated_by')->default('tenant');
            $table->json('raw_response')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
        });

        Schema::create('disbursements', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique();
            $table->string('iotech_transaction_id')->nullable()->index();
            $table->string('client_id')->nullable()->index();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('recipient_phone');
            $table->string('recipient_name')->nullable();
            $table->decimal('amount', 14, 2);
            $table->string('currency', 10)->default('UGX');
            $table->string('status')->default('pending')->index();
            $table->string('notes')->nullable();
            $table->json('raw_response')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disbursements');
        Schema::dropIfExists('iotech_transactions');
    }
};
