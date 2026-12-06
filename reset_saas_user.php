<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'silaswahomeg@gmail.com';
$password = 'Threatmatrix254#';

$user = User::where('email', $email)->first();

if (!$user) {
    echo "User not found locally.\n";
    $user = new User();
    $user->email = $email;
    $user->name = 'Silas';
}

$user->password = $password; // Let the 'hashed' cast handle it
$user->role = 'Superadmin';
$user->save();

$isCorrect = Hash::check($password, $user->fresh()->password);

echo "User: " . $user->email . "\n";
echo "Password Correct: " . ($isCorrect ? "YES" : "NO") . "\n";
echo "Role: " . $user->role . "\n";
echo "Password Hash starts with: " . substr($user->password, 0, 4) . "\n";
