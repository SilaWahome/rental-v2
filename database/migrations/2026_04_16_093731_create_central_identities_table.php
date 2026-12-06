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
        Schema::create('central_identities', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('target_panel'); // 'saas', 'admin', 'tenant'
            $table->string('tenant_id')->nullable(); // For admin/tenant roles
            $table->string('redirect_domain')->nullable(); // Cached domain for speed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('central_identities');
    }
};
