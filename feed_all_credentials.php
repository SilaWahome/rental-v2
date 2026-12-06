<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$users = [
    [
        'email' => 'admin@luxehomes.com',
        'name' => 'Admin User',
        'role' => 'superadmin',
        'password' => 'Admin@1234',
    ],
    [
        'email' => 'silaswahomeg@gmail.com',
        'name' => 'Silas Wahome',
        'role' => 'superadmin',
        'password' => 'Threatmatrix254#',
    ],
    [
        'email' => 'admin@test.com',
        'name' => 'Admin Test',
        'role' => 'admin',
        'password' => 'Admin@1234',
    ],
    [
        'email' => 'silas@luxehomes.com',
        'name' => 'Silas Luxe',
        'role' => 'superadmin',
        'password' => 'Admin@1234',
    ],
    [
        'email' => 'jasta@luxehomes.com',
        'name' => 'Jasta Properties',
        'role' => 'superadmin',
        'password' => 'Admin@1234',
    ],
    [
        'email' => 'test@example.com',
        'name' => 'Test User',
        'role' => 'staff',
        'password' => 'Admin@1234',
    ],
    [
        'email' => 'aquafina@daytoday.co.ke',
        'name' => 'Aquafina',
        'role' => 'admin',
        'password' => 'Threatmatrix254#',
    ]
];

foreach ($users as $uData) {
    $user = User::where('email', $uData['email'])->first();
    if (!$user) {
        $user = new User();
        $user->email = $uData['email'];
    }
    $user->name = $uData['name'];
    $user->role = $uData['role'];
    $user->password = Hash::make($uData['password']);
    $user->is_suspended = false;
    $user->save();
    
    echo "Fed user {$user->email} with role {$user->role} (Password: {$uData['password']})\n";
}

echo "=== Completed feeding credentials! ===\n";
?>
