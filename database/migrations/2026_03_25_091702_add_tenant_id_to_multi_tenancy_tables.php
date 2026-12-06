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
        $tables = [
            'locations',
            'houses',
            'invoices',
            'payments',
            'posts',
            'comments',
            'subscribers',
            'contacts',
            'sms_templates',
            'expenses',
            'audit_logs',
            'announcements',
            'visits',
            'chat_messages',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                if (!Schema::hasColumn($table->getTable(), 'tenant_id')) {
                    $table->foreignId('tenant_id')->nullable()->constrained('tenants')->cascadeOnDelete();
                }
            });
        }

        // Create pivot table for linking Users (Staff/Admins) to Tenants (Projects)
        Schema::create('tenant_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_user');

        $tables = [
            'locations',
            'houses',
            'invoices',
            'payments',
            'posts',
            'comments',
            'subscribers',
            'contacts',
            'sms_templates',
            'expenses',
            'audit_logs',
            'announcements',
            'visits',
            'chat_messages',
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropForeign(['tenant_id']);
                $table->dropColumn('tenant_id');
            });
        }
    }
};
