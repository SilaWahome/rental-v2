<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

foreach (Route::getRoutes() as $r) {
    if ($r->uri() === 'tenant/login') {
        echo "FULL_NAME: [" . $r->getName() . "] URI: [" . $r->uri() . "]\n";
    }
}
echo "DONE\n";
