<?php
use Illuminate\Support\Facades\Route;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$routes = Route::getRoutes();
$tenantRoutes = collect($routes)->filter(function($route) {
    return str_contains($route->uri(), 'tenant');
});

echo "Tenant Related Routes:\n";
foreach ($tenantRoutes as $route) {
    $name = $route->getName() ?: 'NULL';
    $uri = $route->uri();
    if (str_contains($uri, 'login') || str_contains($name, 'login')) {
         echo "MATCHED: URI: $uri | Name: $name\n";
    }
}
echo "All Tenant URIs:\n";
foreach ($tenantRoutes as $route) {
    echo $route->uri() . "\n";
}
