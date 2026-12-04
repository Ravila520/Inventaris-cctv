<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Http\Request;
use App\Http\Controllers\CctvController;
use App\Models\CctvDevice;

$controller = new CctvController();

$realImg = file_get_contents(public_path('images/extracted/page_17_img_0_Image131.jpg'));
$testBase64 = 'data:image/jpeg;base64,' . base64_encode($realImg);

// Test uploading for "Dump Hopper 3"
$req = new Request([
    'camera_name' => 'Dump Hopper 3',
    'ip_address' => '10.3.3.70',
    'image_base64' => $testBase64,
]);

$res = $controller->uploadSnapshot($req);
echo "Result Dump Hopper 3 upload:\n";
echo $res->getContent() . "\n";

$cam = CctvDevice::where('camera_name', 'Dump Hopper 3')->first();
echo "Dump Hopper 3 in DB: image_path = {$cam->image_path}, status = {$cam->status}, file_exists = " . (file_exists(public_path($cam->image_path)) ? 'YES' : 'NO') . "\n";

// Test alias resolution: "MCC TAL 01 Black White"
$req2 = new Request([
    'camera_name' => 'MCC TAL 01 Black White',
    'ip_address' => '10.3.2.230',
    'image_base64' => $testBase64,
]);
$res2 = $controller->uploadSnapshot($req2);
echo "\nResult MCC TAL 01 Black White upload (alias resolution):\n";
echo $res2->getContent() . "\n";

$cam2 = CctvDevice::where('camera_name', 'MCC TAL 1')->first();
echo "MCC TAL 1 in DB: image_path = {$cam2->image_path}, status = {$cam2->status}, file_exists = " . (file_exists(public_path($cam2->image_path)) ? 'YES' : 'NO') . "\n";
