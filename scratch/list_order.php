<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$cams = App\Models\CctvDevice::where('camera_type', 'Thermal')->get(['id', 'camera_name', 'ip_address', 'image_path']);
foreach ($cams as $idx => $c) {
    echo ($idx + 1) . " | ID: " . $c->id . " | " . $c->camera_name . " | " . $c->ip_address . " | " . $c->image_path . "\n";
}

