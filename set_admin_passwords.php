<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\Hash;
use App\Models\User;

$emails = [
    'silaswahomeg@gmail.com',
    'aquafina@daytoday.co.ke',
];
foreach ($emails as $email) {
    $user = User::where('email', $email)->first();
    if ($user) {
        $user->password = Hash::make('Threatmatrix254#');
        $user->save();
        echo "Password reset for $email\n";
    } else {
        echo "User not found: $email\n";
    }
}
?>
