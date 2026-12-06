<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::firstOrNew(['email' => 'jasta@luxehomes.com']);
$user->name = 'Jasta Properties';
$user->password = \Illuminate\Support\Facades\Hash::make('password123');
$user->role = 'Superadmin';
$user->save();
echo "Jasta Properties seeded successfully\n";
