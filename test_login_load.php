<?php

require 'vendor/autoload.php';

try {
    echo "Loading App\Filament\Tenant\Auth\Login...\n";
    $class = new ReflectionClass('App\Filament\Tenant\Auth\Login');
    echo "Class loaded successfully.\n";
    foreach ($class->getProperties() as $prop) {
        echo "Property: " . $prop->getName() . " (" . ($prop->isStatic() ? 'static' : 'non-static') . ")\n";
    }
} catch (Exception $e) {
    echo "Error loading class: " . $e->getMessage() . "\n";
}

try {
    echo "\nLoading App\Filament\Tenant\Pages\Auth\Login...\n";
    if (class_exists('App\Filament\Tenant\Pages\Auth\Login')) {
        $class = new ReflectionClass('App\Filament\Tenant\Pages\Auth\Login');
        echo "Class loaded successfully.\n";
        foreach ($class->getProperties() as $prop) {
            echo "Property: " . $prop->getName() . " (" . ($prop->isStatic() ? 'static' : 'non-static') . ")\n";
        }
    } else {
        echo "Class App\Filament\Tenant\Pages\Auth\Login does not exist.\n";
    }
} catch (Exception $e) {
    echo "Error loading class: " . $e->getMessage() . "\n";
}
