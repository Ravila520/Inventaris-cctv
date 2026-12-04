<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$thermal = CctvDevice::ordered()->get()->where('camera_type', 'Thermal')->values();
echo "Total Thermal in DB: " . $thermal->count() . "\n";
foreach ($thermal as $idx => $c) {
    echo ($idx + 1) . ". ID: {$c->id} | {$c->camera_name} | {$c->ip_address} | {$c->image_path}\n";
}

