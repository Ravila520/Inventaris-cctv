<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cams = \App\Models\CctvDevice::all();
foreach ($cams as $c) {
    if (stripos($c->camera_name, 'handak') !== false || stripos($c->camera_name, 'mcc') !== false || stripos($c->camera_name, 'LS') !== false) {
        echo $c->id . ' | ' . $c->camera_name . ' | ' . $c->ip_address . ' | ' . $c->area_zone . PHP_EOL;
    }
}

