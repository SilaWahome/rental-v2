<?php
/**
 * Compile Technical Documentation PDF using Barryvdh\DomPDF
 */
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

echo "=== LUXEHOMES PDF DOCUMENTATION GENERATOR ===" . PHP_EOL;

try {
    echo "Loading views & compiling HTML..." . PHP_EOL;
    
    // Load the HTML view with current timestamp
    $pdf = Pdf::loadView('docs.technical-documentation');
    
    // Set format options
    $pdf->setPaper('a4', 'portrait');
    $pdf->setWarnings(false);

    $outputPath = __DIR__ . '/public/technical-documentation.pdf';
    
    echo "Rendering PDF and saving to: $outputPath..." . PHP_EOL;
    
    // Save to the public folder
    $pdf->save($outputPath);
    
    if (file_exists($outputPath)) {
        echo "✅ SUCCESS: PDF documentation created successfully! (" . number_format(filesize($outputPath) / 1024, 1) . " KB)" . PHP_EOL;
        echo "URL: http://localhost/rental-website/rental-website/public/technical-documentation.pdf" . PHP_EOL;
    } else {
        echo "❌ ERROR: PDF file was not written to disk." . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "❌ EXCEPTION ENCOUNTERED: " . $e->getMessage() . PHP_EOL;
    echo $e->getTraceAsString() . PHP_EOL;
}
