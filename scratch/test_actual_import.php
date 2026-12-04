<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\CctvController;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

$filePath = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
$uploadedFile = new UploadedFile($filePath, 'Recording Status Log_2026_10_20_12_27_54.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true);

$req = new Request([], ['import_mode' => 'overwrite'], [], [], ['excel_file' => $uploadedFile]);
$controller = new CctvController();
$response = $controller->importExcel($req);

echo "Import Response status: " . $response->getStatusCode() . "\n";
echo "Session message: " . session('success') . "\n";

$all = \App\Models\CctvDevice::count();
$thermal = \App\Models\CctvDevice::where('camera_type', 'Thermal')->count();
$biasa = \App\Models\CctvDevice::where('camera_type', 'Biasa')->count();

echo "After import DB counts:\n";
echo "Total: $all | Thermal: $thermal | Biasa: $biasa\n";

$thermals = \App\Models\CctvDevice::where('camera_type', 'Thermal')->pluck('camera_name')->toArray();
echo "Thermals count: " . count($thermals) . "\n";
foreach (CctvController::$officialThermalCameras as $idx => $expected) {
    if (in_array($expected, $thermals)) {
        echo ($idx + 1) . ". OK: $expected\n";
    } else {
        echo ($idx + 1) . ". MISSING: $expected\n";
    }
}

