<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo json_encode(\Illuminate\Support\Facades\Schema::getColumnListing('clients')) . "\n";
$client = App\Models\Client::latest()->first();
echo "Client Attributes: " . json_encode($client->getAttributes()) . "\n";
