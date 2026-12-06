<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Http;

$apiKey = env('DEEPSEEK_API_KEY');
$apiUrl = 'https://api.deepseek.com/chat/completions';

echo "Testing with Key: $apiKey\n";
echo "Testing with URL: $apiUrl\n";

$response = Http::withoutVerifying()->withHeaders([
    'Authorization' => 'Bearer ' . $apiKey,
    'Content-Type' => 'application/json',
])->post($apiUrl, [
    'model' => 'deepseek-chat',
    'messages' => [
        ['role' => 'user', 'content' => 'hi']
    ],
]);

echo "Status: " . $response->status() . "\n";
echo "Body: " . $response->body() . "\n";
