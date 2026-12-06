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
        try {
            Schema::table('houses', function (Blueprint $table) {
                $table->index('status');
            });
        } catch (\Exception $e) {
            // Index might already exist
        }

        /*
        Schema::table('invoices', function (Blueprint $table) {
            $table->index(['month', 'year']);
            $table->index('status');
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('houses', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        /*
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['month', 'year']);
            $table->dropIndex(['status']);
        });
        */
    }
};
