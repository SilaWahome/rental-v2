<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\SmsTemplate;
use App\Models\Tenant;

try {
    $tenant = Tenant::first();
    if (!$tenant) {
        echo "No tenant found to test with.\n";
        exit(0);
    }

    echo "Testing SmsTemplate with tenant: " . $tenant->name . " (ID: " . $tenant->id . ")\n";

    $template = SmsTemplate::create([
        'tenant_id' => $tenant->id,
        'title' => 'Test Template',
        'content' => 'Test Content',
    ]);

    if ($template->tenant_id === $tenant->id && $template->tenant->id === $tenant->id) {
        echo "SUCCESS: SmsTemplate relationship is working correctly.\n";
    } else {
        echo "FAILURE: SmsTemplate relationship is NOT working correctly.\n";
    }

    // Clean up
    $template->delete();

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
