<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\AuditLog;
use App\Models\Tenant;

try {
    $tenant = Tenant::first();
    if (!$tenant) {
        echo "No tenant found to test with.\n";
        exit(0);
    }

    echo "Testing AuditLog with tenant: " . $tenant->name . " (ID: " . $tenant->id . ")\n";

    $log = AuditLog::create([
        'tenant_id' => $tenant->id,
        'user_id' => 1, // Assuming admin user exists
        'event' => 'test_verification',
        'path' => '/test',
        'method' => 'GET',
        'status_code' => 200,
        'ip_address' => '127.0.0.1',
    ]);

    if ($log->tenant_id === $tenant->id && $log->tenant->id === $tenant->id) {
        echo "SUCCESS: AuditLog relationship is working correctly.\n";
    } else {
        echo "FAILURE: AuditLog relationship is NOT working correctly.\n";
    }

    // Clean up
    $log->delete();

} catch (\Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
