<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;
use Illuminate\Http\Request;

// Simulasikan import file user
$file = new \Illuminate\Http\UploadedFile(
    'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx',
    'Recording Status Log_2026_10_20_12_27_54.xlsx',
    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    null,
    true
);

$request = Request::create('/cctv/import-excel', 'POST', ['import_mode' => 'overwrite'], [], ['excel_file' => $file]);

$controller = new \App\Http\Controllers\CctvController();
$response = $controller->importExcel($request);

echo "Import Response status: " . $response->getStatusCode() . "\n";
echo "Session message: " . session('success') . " | Error: " . session('error') . "\n";
echo "Total CCTV in DB now: " . CctvDevice::count() . "\n";
echo "Thermal in DB now: " . CctvDevice::where('camera_type', 'Thermal')->count() . "\n";
echo "Regular in DB now: " . CctvDevice::where('camera_type', 'Biasa')->count() . "\n";
echo "Online in DB now: " . CctvDevice::where('status', 'Online')->count() . "\n";
echo "Offline in DB now: " . CctvDevice::where('status', 'Offline')->count() . "\n";

