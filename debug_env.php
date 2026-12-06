<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$key = env('DEEPSEEK_API_KEY');
echo "KEY: " . $key . "\n";
echo "LENGTH: " . strlen($key) . "\n";
echo "URL: " . env('DEEPSEEK_API_URL') . "\n";
