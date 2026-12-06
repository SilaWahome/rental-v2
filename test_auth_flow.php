<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use App\Models\User;

echo "=== Testing Auth Attempt for admin@luxehomes.com ===" . PHP_EOL;

// Test the 'web' guard (used by admin panel)
$result = Auth::guard('web')->attempt([
    'email'    => 'admin@luxehomes.com',
    'password' => 'password',
]);
echo "Auth::guard('web')->attempt() result: " . ($result ? 'SUCCESS ✓' : 'FAILED ✗') . PHP_EOL;

if ($result) {
    $user = Auth::guard('web')->user();
    echo "Logged in as: " . $user->email . PHP_EOL;
    echo "canAccessPanel(admin): ";
    try {
        $panel = app(\Filament\Facades\Filament::class)->getPanel('admin');
        echo ($user->canAccessPanel($panel) ? 'YES ✓' : 'NO ✗') . PHP_EOL;
    } catch (\Exception $e) {
        echo "Error: " . $e->getMessage() . PHP_EOL;
    }
    Auth::guard('web')->logout();
}

echo PHP_EOL . "=== Testing Auth for silaswahomeg@gmail.com (saas) ===" . PHP_EOL;
$result2 = Auth::guard('web')->attempt([
    'email'    => 'silaswahomeg@gmail.com',
    'password' => 'Threatmatrix254#',
]);
echo "Auth::guard('web')->attempt() result: " . ($result2 ? 'SUCCESS ✓' : 'FAILED ✗') . PHP_EOL;

// Test what happens when canAccessPanel is called
echo PHP_EOL . "=== Testing canAccessPanel directly ===" . PHP_EOL;
$u1 = User::where('email', 'admin@luxehomes.com')->first();
$u2 = User::where('email', 'silaswahomeg@gmail.com')->first();

try {
    $adminPanel = app(\Filament\Panel::class, ['id' => 'admin']);
} catch (\Exception $e) {
    // Try a different approach
    echo "Panel instantiation error: " . $e->getMessage() . PHP_EOL;
}

echo "u1->isSuspended(): " . ($u1->isSuspended() ? 'true' : 'false') . PHP_EOL;
echo "u1->isAdmin(): " . ($u1->isAdmin() ? 'true' : 'false') . PHP_EOL;
echo "u2->isSuperAdmin(): " . ($u2->isSuperAdmin() ? 'true' : 'false') . PHP_EOL;
echo "u2->isAdmin(): " . ($u2->isAdmin() ? 'true' : 'false') . PHP_EOL;

echo PHP_EOL . "=== DONE ===" . PHP_EOL;
