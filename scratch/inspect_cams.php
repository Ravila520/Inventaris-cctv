<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::all();
echo "Total CCTV Devices: " . $cams->count() . "\n";
echo "Printing all with 'PTZ' or 'Thermal' or in the 8 areas:\n";
foreach ($cams as $c) {
    if (str_contains(strtolower($c->camera_name), 'ptz') || 
        str_contains(strtolower($c->camera_name), 'thermal') || 
        str_contains(strtolower($c->camera_name), 'mcc') || 
        str_contains(strtolower($c->camera_name), 'handak') || 
        str_contains(strtolower($c->camera_name), 'stockpile') || 
        str_contains(strtolower($c->camera_name), 'hopper')) {
        echo "{$c->id} | {$c->camera_name} | {$c->ip_address} | {$c->camera_type} | {$c->area_zone}\n";
    }
}

