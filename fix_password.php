<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== PASSWORD VERIFICATION ===\n";
$client = \App\Models\Client::find('aquafina');
if (!$client) { echo "No client 'aquafina'\n"; exit; }

tenancy()->initialize($client);
$admin = \App\Models\User::where('email', 'aquafina@daytoday.co.ke')->first();
if (!$admin) { echo "No admin user in tenant DB!\n"; exit; }

echo "Admin email: {$admin->email}\n";
echo "Admin role:  {$admin->role}\n";
echo "Password hash starts with: " . substr($admin->password, 0, 10) . "...\n";

$testPass = 'Threatmatrix254#';
$matches = \Illuminate\Support\Facades\Hash::check($testPass, $admin->password);
echo "Password 'Threatmatrix254#' matches: " . ($matches ? 'YES' : 'NO') . "\n";

if (!$matches) {
    echo "\n=> Resetting password...\n";
    $admin->password = \Illuminate\Support\Facades\Hash::make($testPass);
    $admin->save();
    echo "Password reset done. Verifying: " . (\Illuminate\Support\Facades\Hash::check($testPass, $admin->fresh()->password) ? 'YES' : 'NO') . "\n";
}

tenancy()->end();
echo "\nDone!\n";
