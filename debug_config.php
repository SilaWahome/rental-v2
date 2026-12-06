<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Check key configuration values
echo "=== App Configuration ===" . PHP_EOL;
echo "APP_URL: " . config('app.url') . PHP_EOL;
echo "APP_ENV: " . config('app.env') . PHP_EOL;

echo PHP_EOL . "=== Livewire Configuration ===" . PHP_EOL;
echo "asset_url: " . (config('livewire.asset_url') ?? 'null (uses APP_URL)') . PHP_EOL;

echo PHP_EOL . "=== Session Configuration ===" . PHP_EOL;
echo "SESSION_DRIVER: " . config('session.driver') . PHP_EOL;
echo "SESSION_DOMAIN: " . (config('session.domain') ?? 'null') . PHP_EOL;
echo "SESSION_PATH: " . config('session.path') . PHP_EOL;
echo "SESSION_SECURE: " . (config('session.secure') ? 'true' : 'false') . PHP_EOL;
echo "SESSION_SAME_SITE: " . config('session.same_site') . PHP_EOL;

echo PHP_EOL . "=== Livewire Route URL ===" . PHP_EOL;
try {
    $url = route('livewire.update', [], true);
    echo "livewire.update route: " . $url . PHP_EOL;
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "=== Testing hash check with new password ===" . PHP_EOL;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
$u = User::where('email', 'admin@luxehomes.com')->first();
if ($u) {
    echo "Password 'Admin@1234' matches: " . (Hash::check('Admin@1234', $u->password) ? 'YES ✓' : 'NO ✗') . PHP_EOL;
}
