<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$rows = \DB::table('tenant_user')->get();
echo "--- tenant_user table rows (" . count($rows) . ") ---\n";
foreach ($rows as $row) {
    print_r($row);
}
