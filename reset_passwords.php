<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

$newPassword = 'Admin@1234';

// Reset admin@luxehomes.com
$u1 = User::where('email', 'admin@luxehomes.com')->first();
if ($u1) {
    $u1->password = Hash::make($newPassword);
    $u1->save();
    $ok = Hash::check($newPassword, $u1->fresh()->password);
    echo "[admin@luxehomes.com] Password reset: " . ($ok ? "SUCCESS ✓" : "FAILED ✗") . PHP_EOL;
} else {
    echo "[admin@luxehomes.com] User NOT FOUND!" . PHP_EOL;
}

// Also ensure silaswahomeg@gmail.com is set to same password  
$u2 = User::where('email', 'silaswahomeg@gmail.com')->first();
if ($u2) {
    $u2->password = Hash::make($newPassword);
    $u2->save();
    $ok = Hash::check($newPassword, $u2->fresh()->password);
    echo "[silaswahomeg@gmail.com] Password reset: " . ($ok ? "SUCCESS ✓" : "FAILED ✗") . PHP_EOL;
} else {
    echo "[silaswahomeg@gmail.com] User NOT FOUND!" . PHP_EOL;
}

// Clear rate limit cache (Livewire rate limiter uses Laravel cache)
try {
    DB::table('cache')->where('key', 'like', '%throttle%')->delete();
    DB::table('cache')->where('key', 'like', '%rate_limit%')->delete();
    echo "Rate limit cache cleared ✓" . PHP_EOL;
} catch (\Exception $e) {
    echo "Cache clear note: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;
echo "=== DONE ===" . PHP_EOL;
echo "You can now log in with:" . PHP_EOL;
echo "  Email:    admin@luxehomes.com" . PHP_EOL;
echo "  Password: $newPassword" . PHP_EOL;
echo "  OR" . PHP_EOL;
echo "  Email:    silaswahomeg@gmail.com" . PHP_EOL;
echo "  Password: $newPassword" . PHP_EOL;
