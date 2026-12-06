<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('client_id')->nullable()->index();
            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->string('booking_type')->default('airbnb'); // airbnb | hotel
            $table->string('guest_name');
            $table->string('guest_email');
            $table->string('guest_phone');
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('nights')->default(1);
            $table->decimal('nightly_rate', 14, 2);
            $table->decimal('total_amount', 14, 2);
            $table->string('status')->default('pending')->index(); // pending, confirmed, checked_in, checked_out, cancelled
            $table->string('payment_status')->default('unpaid')->index(); // unpaid, paid
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
