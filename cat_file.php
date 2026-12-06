<?php
$content = file_get_contents('app/Filament/Pages/GeneralSettings.php');
echo "FILE LENGTH: " . strlen($content) . "\n";
echo "--- CONTENT ---\n";
echo $content;
echo "\n--- END ---\n";
