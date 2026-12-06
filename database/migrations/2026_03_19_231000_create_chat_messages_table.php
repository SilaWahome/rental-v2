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
        Schema::create('chat_messages', function (Blueprint $row) {
            $row->uuid('id')->primary();
            $row->foreignUuid('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $row->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $row->string('sender_type'); // 'tenant' or 'user'
            $row->text('message');
            $row->timestamp('read_at')->nullable();
            $row->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};
