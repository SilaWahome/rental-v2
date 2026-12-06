<?php
exec('php artisan list 2>&1', $out);
file_put_contents('catch.txt', implode("\n", $out));
