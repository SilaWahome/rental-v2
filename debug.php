<?php
try {
    require __DIR__.'/vendor/autoload.php';
    $app = require_once __DIR__.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->handle(
        new Symfony\Component\Console\Input\StringInput('list'),
        new Symfony\Component\Console\Output\BufferedOutput()
    );
} catch (\Throwable $e) {
    file_put_contents('debug_error.txt', $e->getMessage() . "\n" . $e->getFile() . ':' . $e->getLine() . "\n" . $e->getTraceAsString());
}
