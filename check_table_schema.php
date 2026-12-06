<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$columns = Illuminate\Support\Facades\Schema::getColumnListing('clients');
print_r($columns);

$aquafina = Illuminate\Support\Facades\DB::table('clients')->where('id', 'aquafina')->first();
print_r($aquafina);
