<?php
$data = json_decode(file_get_contents('c:/wamp64/www/Rental-house-management-system-main/rental-website/routes_debug.json'), true);
foreach ($data as $r) {
    if ($r['uri'] === 'tenant/login') {
        echo 'Name: ' . $r['name'] . ' | URI: ' . $r['uri'] . PHP_EOL;
    }
}
