<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'locations',
            'houses',
            'tenants',
            'invoices',
            'payments',
            'expenses',
            'settings',
            'announcements',
            'contacts',
            'utilities',
            'water_garbages',
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'client_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->string('client_id')->nullable()->index();
                    $table->foreign('client_id')->references('id')->on('clients')->nullOnDelete();
                });
            }
        }

        if (!Schema::hasTable('client_user')) {
            Schema::create('client_user', function (Blueprint $table) {
                $table->id();
                $table->string('client_id');
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->timestamps();

                $table->foreign('client_id')->references('id')->on('clients')->cascadeOnDelete();
                $table->unique(['client_id', 'user_id']);
            });
        }

        if (Schema::hasTable('houses')) {
            Schema::table('houses', function (Blueprint $table) {
                if (!Schema::hasColumn('houses', 'property_category')) {
                    $table->string('property_category')->default('residential')->after('type');
                }
                if (!Schema::hasColumn('houses', 'shop_name')) {
                    $table->string('shop_name')->nullable()->after('property_category');
                }
                if (!Schema::hasColumn('houses', 'floor_area_sqm')) {
                    $table->decimal('floor_area_sqm', 10, 2)->nullable()->after('shop_name');
                }
                if (!Schema::hasColumn('houses', 'is_hotel')) {
                    $table->boolean('is_hotel')->default(false)->after('is_airbnb');
                }
            });
        }

        if (Schema::hasTable('clients')) {
            Schema::table('clients', function (Blueprint $table) {
                if (!Schema::hasColumn('clients', 'mobile_money_number')) {
                    $table->string('mobile_money_number')->nullable();
                }
                if (!Schema::hasColumn('clients', 'mobile_money_provider')) {
                    $table->string('mobile_money_provider')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('client_user');
    }
};
