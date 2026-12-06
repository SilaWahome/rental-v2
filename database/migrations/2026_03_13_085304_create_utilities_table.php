<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('utilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('month');
            $table->string('year');
            $table->integer('water_start_units')->default(0);
            $table->integer('water_end_units')->default(0);
            $table->decimal('water_rate', 10, 2)->default(0);
            $table->decimal('water_total', 10, 2)->virtualAs('(water_end_units - water_start_units) * water_rate');
            $table->decimal('garbage_fee', 10, 2)->default(5000); // Default as per request
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('utilities');
    }
};
