<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$officialOrder = [
    'mcc tal 01 black white', 'mcc tal 01 thermal', 'mcc tal 01 ptz',
    'mcc tal 02 black white', 'mcc tal 02 thermal', 'mcc tal 02 ptz',
    'stockpile tls 1 black white', 'stockpile tls 1 thermal', 'stockpile tls 1 ptz',
    'stockpile tls 2 ptz', 'stockpile tls 2 black white', 'stockpile tls 2 thermal',
    'stockpile 4 banko thermal', 'stockpile 4 banko black white', 'stockpile 4 banko ptz',
    'dump hopper 3 black white', 'dump hopper 3 thermal', 'dump hopper 3 ptz',
    'dump hopper 4 ptz', 'dump hopper 4 black white', 'dump hopper 4 thermal',
    'gudang handak tal black white', 'gudang handak tal thermal', 'gudang handak tal ptz'
];

$cameras = CctvDevice::ordered()->get();
$thermalCameras = $cameras->where('camera_type', 'Thermal')->sortBy(function ($cam) use ($officialOrder) {
    $cName = strtolower(trim($cam->camera_name));
    foreach ($officialOrder as $idx => $name) {
        if ($name === $cName || str_contains($cName, $name) || str_contains($name, $cName)) {
            return $idx;
        }
    }
    return 999;
})->values();

echo "Total Thermal in Print Report: " . $thermalCameras->count() . "\n";
foreach ($thermalCameras as $i => $c) {
    $page = 12 + floor($i / 3);
    $slot = ($i % 3) + 1;
    echo "Hal $page [Slot $slot]: No " . ($i + 1) . " -> {$c->camera_name} ({$c->ip_address}) - Area: {$c->area_zone}\n";
}

