<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Parse template and simulate sending SMS
     */
    public function sendSms(Tenant $tenant, string $templateContent): bool
    {
        $message = $this->parseTemplate($tenant, $templateContent);

        // Simulated SMS Send
        $phone = $tenant->phone_number ?? $tenant->phone;

        if (!$phone) {
            Log::warning("Cannot send SMS to {$tenant->name} - No phone number found.");
            return false;
        }

        Log::info("\n=== SIMULATED SMS ===" .
            "\nTo: " . $phone .
            "\nMessage:\n" . $message .
            "\n=====================\n");

        return true;
    }

    /**
     * Replace template variables with tenant data
     */
    protected function parseTemplate(Tenant $tenant, string $templateContent): string
    {
        $dateAdmitted = $tenant->date_admitted ? \Carbon\Carbon::parse($tenant->date_admitted) : null;
        $nextDueDate = $dateAdmitted ? $dateAdmitted->copy()->addMonths(3)->format('d M Y') : 'N/A';

        $replacements = [
            '{tenant_name}' => $tenant->name ?? $tenant->tenant_name,
            '{house_number}' => $tenant->house ? $tenant->house->house_number : 'Unknown',
            '{date_admitted}' => $dateAdmitted ? $dateAdmitted->format('d M Y') : 'N/A',
            '{next_due_date}' => $nextDueDate,
            '{website_name}' => config('app.name'),
        ];

        return str_replace(
            array_keys($replacements),
            array_values($replacements),
            $templateContent
        );
    }
}
