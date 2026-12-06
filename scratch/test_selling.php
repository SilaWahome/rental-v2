<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;
use App\Models\House;

$client = Client::find('jasta');
$client->run(function () {
    $house = House::first();
    if ($house) {
        $house->update([
            'is_selling' => true,
            'sale_price' => 500000000,
            'description' => 'Test Selling Property'
        ]);
        echo "Updated House ID {$house->id} to Selling\n";
    } else {
        echo "No houses found for jasta\n";
    }
});
