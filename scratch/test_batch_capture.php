<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\CctvController;
use App\Models\CctvDevice;

$controller = new CctvController();

echo "=== TESTING BATCH CAPTURE (ALL 24 OFFICIAL CAMERAS) ===\n";

for ($i = 0; $i < 24; $i++) {
    $req = new Request(['camera_index' => $i]);
    $res = $controller->batchCapture($req);
    $data = json_decode($res->getContent(), true);
    
    $num = $i + 1;
    $status = $data['status'] ?? 'err';
    $name = $data['camera_name'] ?? 'Unknown';
    $img = $data['image_url'] ?? 'none';
    $done = !empty($data['done']) ? '[DONE]' : '';
    
    echo "{$num}. [{$status}] {$name} -> {$img} {$done}\n";
}

echo "\n=== VERIFYING DATABASE STATE FOR 24 THERMAL CAMERAS ===\n";
$thermals = CctvDevice::where('camera_type', 'Thermal')->get();
echo "Total Thermal cameras in DB: " . $thermals->count() . "\n";
foreach ($thermals as $idx => $cam) {
    $exists = (!empty($cam->image_path) && file_exists(public_path($cam->image_path))) ? 'EXISTS' : 'MISSING';
    echo ($idx + 1) . ". {$cam->camera_name} | status: {$cam->status} | img: {$cam->image_path} [{$exists}]\n";
}

