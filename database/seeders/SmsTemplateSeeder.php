<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SmsTemplate;

class SmsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SmsTemplate::updateOrCreate(
            ['title' => 'Welcome Message'],
            [
                'content' => "Hello {tenant_name}, welcome to {website_name}! You can access your tenant portal at: " . url('/tenant') . " . Use your email and the password provided by the manager to log in."
            ]
        );

        SmsTemplate::updateOrCreate(
            ['title' => 'Payment Reminder'],
            [
                'content' => "Dear {tenant_name}, this is a reminder that your rent for house {house_number} is due soon. Please ensure payment by {next_due_date}."
            ]
        );
    }
}
