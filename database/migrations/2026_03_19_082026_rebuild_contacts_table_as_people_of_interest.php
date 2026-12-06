<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            // Drop old message-inbox columns
            $table->dropColumn(['email', 'subject', 'message', 'is_read']);

            // Add people-of-interest columns
            $table->string('role')->after('name');
            $table->string('phone')->after('role');
            $table->string('availability')->nullable()->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'availability']);

            $table->string('email')->after('name');
            $table->string('subject')->nullable()->after('email');
            $table->text('message')->after('subject');
            $table->boolean('is_read')->default(false)->after('message');
        });
    }
};
