<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\CctvController;
use App\Models\CctvDevice;

echo "Controller Loaded Successfully!\n";
echo "Official Thermal List Count: " . count(CctvController::$officialThermalCameras) . "\n";
echo "DB Total: " . CctvDevice::count() . "\n";
echo "DB Thermal: " . CctvDevice::where('camera_type', 'Thermal')->count() . "\n";
echo "DB Biasa: " . CctvDevice::where('camera_type', 'Biasa')->count() . "\n";

