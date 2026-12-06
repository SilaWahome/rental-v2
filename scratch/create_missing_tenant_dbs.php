<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Client;

foreach (Client::all() as $client) {
    $dbName = $client->database()->getName();
    $manager = $client->database()->manager();

    if (! $manager->databaseExists($dbName)) {
        echo "Creating database: {$dbName}\n";
        $manager->createDatabase($client);
    } else {
        echo "Database already exists: {$dbName}\n";
    }
}

echo "\nAll tenant databases are now present.\n";
