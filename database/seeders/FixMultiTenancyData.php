<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class FixMultiTenancyData extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the default "Main Office" organization
        $org = \App\Models\Tenant::updateOrCreate(
            ['email' => 'admin@luxehomes.com'],
            [
                'name' => 'Main Office',
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'uuid' => (string) \Illuminate\Support\Str::uuid(),
            ]
        );

        // Link all existing users to this organization
        \App\Models\User::all()->each(function ($user) use ($org) {
            $user->tenants()->syncWithoutDetaching([$org->id]);
        });

        // Link all existing data to this organization
        \App\Models\Location::query()->whereNull('tenant_id')->update(['tenant_id' => $org->id]);
        \App\Models\House::query()->whereNull('tenant_id')->update(['tenant_id' => $org->id]);
        \App\Models\Tenant::where('id', '!=', $org->id)->whereNull('tenant_id')->update(['tenant_id' => $org->id]);
        
        // Also update other tables if they have data
        $tables = [
            'invoices', 'payments', 'posts', 'comments', 'subscribers', 
            'contacts', 'sms_templates', 'expenses', 'audit_logs', 
            'announcements', 'visits', 'chat_messages'
        ];

        foreach ($tables as $table) {
            \Illuminate\Support\Facades\DB::table($table)->whereNull('tenant_id')->update(['tenant_id' => $org->id]);
        }
    }
}
