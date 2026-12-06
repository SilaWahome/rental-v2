<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;

$emails = ['admin@luxehomes.com', 'silaswahomeg@gmail.com'];
foreach ($emails as $email) {
    $user = User::where('email', $email)->first();
    if (!$user) continue;

    Auth::login($user);
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    echo "=== USER: {$user->email} ===\n";
    foreach (Filament::getCurrentPanel()->getResources() as $resource) {
        try {
            $scoped = $resource::isScopedToTenant();
            $canAccess = $resource::canAccess();
            echo "  - Resource: $resource | Scoped: " . ($scoped ? "YES" : "NO") . " | canAccess: " . ($canAccess ? "YES" : "NO") . "\n";
        } catch (\Throwable $e) {
            echo "  - Resource: $resource | Error: " . $e->getMessage() . "\n";
        }
    }
    echo "\n";
}
