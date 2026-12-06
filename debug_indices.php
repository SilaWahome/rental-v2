<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Tenant;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$tenant = Tenant::find('jasta');

if (!$tenant) {
    die("Tenant jasta not found!\n");
}

tenancy()->initialize($tenant);

try {
    echo "Checking houses status index...\n";
    Schema::table('houses', function ($table) {
        $table->index('status');
    });
    echo "Index added successfully!\n";
} catch (\Exception $e) {
    echo "Error adding index to houses: " . $e->getMessage() . "\n";
}

try {
    echo "Checking invoices indices...\n";
    Schema::table('invoices', function ($table) {
        $table->index(['month', 'year']);
        $table->index('status');
    });
    echo "Invoices indices added successfully!\n";
} catch (\Exception $e) {
    echo "Error adding index to invoices: " . $e->getMessage() . "\n";
}
