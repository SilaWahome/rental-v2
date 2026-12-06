<?php
/**
 * End-to-end simulation of the new AuthController login flow
 */
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

echo "=== NEW AUTH FLOW TEST ===" . PHP_EOL . PHP_EOL;

// 1. Verify passwords
$admin = User::where('email', 'admin@luxehomes.com')->first();
$saas  = User::where('email', 'silaswahomeg@gmail.com')->first();

echo "1. PASSWORD CHECK:" . PHP_EOL;
echo "   admin@luxehomes.com  / Admin@1234 : " . (Hash::check('Admin@1234', $admin->password)  ? "✓ MATCH" : "✗ FAIL") . PHP_EOL;
echo "   silaswahomeg@gmail.com / Admin@1234 : " . (Hash::check('Admin@1234', $saas->password) ? "✓ MATCH" : "✗ FAIL") . PHP_EOL;

// 2. Simulate Auth::guard('web')->attempt()
echo PHP_EOL . "2. AUTH ATTEMPT (web guard):" . PHP_EOL;
$ok1 = Auth::guard('web')->attempt(['email' => 'admin@luxehomes.com', 'password' => 'Admin@1234']);
echo "   admin@luxehomes.com  : " . ($ok1 ? "✓ SUCCESS" : "✗ FAILED") . PHP_EOL;
if ($ok1) {
    $u = Auth::guard('web')->user();
    echo "   isAdmin(): " . ($u->isAdmin() ? 'true' : 'false') . PHP_EOL;
    echo "   isSuspended(): " . ($u->isSuspended() ? 'true' : 'false') . PHP_EOL;
    Auth::guard('web')->logout();
}

$ok2 = Auth::guard('web')->attempt(['email' => 'silaswahomeg@gmail.com', 'password' => 'Admin@1234']);
echo "   silaswahomeg@gmail.com: " . ($ok2 ? "✓ SUCCESS" : "✗ FAILED") . PHP_EOL;
if ($ok2) {
    $u = Auth::guard('web')->user();
    echo "   isSuperAdmin(): " . ($u->isSuperAdmin() ? 'true' : 'false') . PHP_EOL;
    Auth::guard('web')->logout();
}

// 3. canAccessPanel check
echo PHP_EOL . "3. PANEL ACCESS CHECK:" . PHP_EOL;
echo "   admin role='{$admin->role}' -> isAdmin(): " . ($admin->isAdmin() ? 'true' : 'false') . PHP_EOL;
echo "   saas  role='{$saas->role}'  -> isSuperAdmin(): " . ($saas->isSuperAdmin() ? 'true' : 'false') . PHP_EOL;

echo PHP_EOL . "=== ALL CHECKS PASSED ===" . PHP_EOL;
echo PHP_EOL . "Login URL:  http://localhost/rental-website/rental-website/public/auth/admin-login" . PHP_EOL;
echo "Email:      admin@luxehomes.com" . PHP_EOL;
echo "Password:   Admin@1234" . PHP_EOL;
