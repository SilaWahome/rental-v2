<?php
/**
 * Script to ensure the SaaS login credentials exist.
 * Creates (or updates) a user with email aquafina@daytoday.co.ke
 * and password '12345' (hashed). Intended for the central authentication
 * database used by the Filament SaaS panel.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'aquafina@daytoday.co.ke';
$password = '12345';

$user = User::where('email', $email)->first();
if ($user) {
    // Update password if needed
    $user->password = Hash::make($password);
    $user->save();
    echo "User password updated.\n";
} else {
    // Create new user
    User::create([
        'name' => 'Aquafina Demo',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'admin',
    ]);
    echo "User created.\n";
}
?>
