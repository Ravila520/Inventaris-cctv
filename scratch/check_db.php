<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

echo "Total CCTV in DB: " . CctvDevice::count() . "\n";
echo "Thermal in DB: " . CctvDevice::where('camera_type', 'Thermal')->count() . "\n";
echo "With Image in DB: " . CctvDevice::whereNotNull('image_path')->count() . "\n";

