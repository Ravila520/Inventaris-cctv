<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

echo "--- BEFORE UPDATE ---\n";
echo "Total cameras: " . CctvDevice::count() . "\n";
echo "Thermal cameras: " . CctvDevice::where('camera_type', 'Thermal')->count() . "\n";
echo "Biasa cameras: " . CctvDevice::where('camera_type', 'Biasa')->count() . "\n";

// Official 24 camera configurations
$official24 = [
    'Dump Hopper 3' => ['ip' => '10.3.3.70', 'area' => 'UPTE', 'img' => 'images/extracted/page_17_img_0_Image131.jpg', 'rate' => '94%'],
    'Stockpile 3 BANKO [1]' => ['ip' => '10.3.3.201', 'area' => 'UPTE', 'img' => 'images/extracted/page_17_img_1_Image132.jpg', 'rate' => '94%'],
    'Stockpile 3 BANKO [2]' => ['ip' => '10.3.3.201', 'area' => 'UPTE', 'img' => 'images/extracted/page_17_img_2_Image133.jpg', 'rate' => '97%'],
    'Dump Hopper 4' => ['ip' => '10.3.5.214', 'area' => 'UPTE', 'img' => 'images/extracted/page_19_img_0_Image139.jpg', 'rate' => '94%'],
    'Stockpile LS DH4' => ['ip' => '10.3.5.216', 'area' => 'UPTE', 'img' => 'images/extracted/page_19_img_1_Image140.jpg', 'rate' => '94%'],
    'Stockpile LS DH4 [Thermal]' => ['ip' => '10.3.5.216', 'area' => 'UPTE', 'img' => 'images/extracted/page_19_img_2_Image141.jpg', 'rate' => '94%'],
    'Gudang Handak TAL' => ['ip' => '10.3.3.183', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_14_img_0_Image119.jpg', 'rate' => '98%'],
    'Gudang Handak TAL Thermal [1]' => ['ip' => '10.3.3.178', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_14_img_1_Image120.jpg', 'rate' => '98%'],
    'Gudang Handak TAL Thermal [2]' => ['ip' => '10.3.3.178', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_14_img_2_Image121.jpg', 'rate' => '98%'],
    'MCC TAL 1' => ['ip' => '10.3.2.231', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_15_img_0_Image123.jpg', 'rate' => '99%'],
    'MCC TAL 1 Thermal 1' => ['ip' => '10.3.2.230', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_15_img_1_Image124.jpg', 'rate' => '99%'],
    'MCC TAL 1 Thermal 2' => ['ip' => '10.3.2.230', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_15_img_2_Image125.jpg', 'rate' => '99%'],
    'MCC TAL 2' => ['ip' => '10.3.2.242', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_16_img_0_Image127.jpg', 'rate' => '99%'],
    'MCC TAL 2 Thermal 1' => ['ip' => '10.3.2.240', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_16_img_1_Image128.jpg', 'rate' => '99%'],
    'MCC TAL 2 Thermal 2' => ['ip' => '10.3.2.240', 'area' => 'Man Pengamanan', 'img' => 'images/extracted/page_16_img_2_Image129.jpg', 'rate' => '99%'],
    'Stockpile 4 BANKO 1' => ['ip' => '10.3.3.211', 'area' => 'UPTE', 'img' => 'images/extracted/page_13_img_0_Image115.jpg', 'rate' => '99%'],
    'Stockpile 4 BANKO Thermal 1' => ['ip' => '10.3.3.210', 'area' => 'UPTE', 'img' => 'images/extracted/page_13_img_1_Image116.jpg', 'rate' => '99%'],
    'Stockpile 4 BANKO Thermal 2' => ['ip' => '10.3.3.210', 'area' => 'UPTE', 'img' => 'images/extracted/page_13_img_2_Image117.jpg', 'rate' => '99%'],
    'Stockpile 1 TAL' => ['ip' => '10.3.2.232', 'area' => 'UPTE', 'img' => 'images/extracted/page_18_img_0_Image135.jpg', 'rate' => '97%'],
    'Stockpile TLS 1 Thermal' => ['ip' => '10.3.2.219', 'area' => 'UPTE', 'img' => 'images/extracted/page_18_img_1_Image136.jpg', 'rate' => '99%'],
    'Stockpile TLS 1 BW' => ['ip' => '10.3.2.236', 'area' => 'UPTE', 'img' => 'images/extracted/page_18_img_2_Image137.jpg', 'rate' => '99%'],
    'Stockpile 2 TAL [1]' => ['ip' => '10.3.2.238', 'area' => 'UPTE', 'img' => 'images/extracted/page_12_img_0_Image111.jpg', 'rate' => '99%'],
    'Stockpile 2 TAL Thermal [1]' => ['ip' => '10.3.2.237', 'area' => 'UPTE', 'img' => 'images/extracted/page_12_img_1_Image112.jpg', 'rate' => '99%'],
    'Stockpile 2 TAL Thermal [2]' => ['ip' => '10.3.2.237', 'area' => 'UPTE', 'img' => 'images/extracted/page_12_img_2_Image113.jpg', 'rate' => '99%'],
];

// Step 1: Set ALL cameras to 'Biasa' first
CctvDevice::query()->update(['camera_type' => 'Biasa']);

// Step 2: Specific mapping of existing DB cameras to the 24 official cameras
// Gudang Handak TAL (ID 5: 10.3.3.183)
$c = CctvDevice::find(5);
if ($c) {
    $c->update(['camera_name' => 'Gudang Handak TAL', 'camera_type' => 'Thermal', 'image_path' => $official24['Gudang Handak TAL']['img']]);
}
// Gudang Handak TAL Thermal [1] (ID 6: 10.3.3.178)
$c = CctvDevice::find(6);
if ($c) {
    $c->update(['camera_name' => 'Gudang Handak TAL Thermal [1]', 'camera_type' => 'Thermal', 'image_path' => $official24['Gudang Handak TAL Thermal [1]']['img']]);
}
// Gudang Handak TAL Thermal [2] (ID 7: 10.3.3.178)
$c = CctvDevice::find(7);
if ($c) {
    $c->update(['camera_name' => 'Gudang Handak TAL Thermal [2]', 'camera_type' => 'Thermal', 'image_path' => $official24['Gudang Handak TAL Thermal [2]']['img']]);
}
// MCC TAL 1 (ID 12: 10.3.2.231)
$c = CctvDevice::find(12);
if ($c) {
    $c->update(['camera_name' => 'MCC TAL 1', 'camera_type' => 'Thermal', 'image_path' => $official24['MCC TAL 1']['img']]);
}
// MCC TAL 1 Thermal 1 (ID 13: 10.3.2.230)
$c = CctvDevice::find(13);
if ($c) {
    $c->update(['camera_name' => 'MCC TAL 1 Thermal 1', 'camera_type' => 'Thermal', 'image_path' => $official24['MCC TAL 1 Thermal 1']['img']]);
}
// MCC TAL 1 Thermal 2 (ID 14: 10.3.2.230)
$c = CctvDevice::find(14);
if ($c) {
    $c->update(['camera_name' => 'MCC TAL 1 Thermal 2', 'camera_type' => 'Thermal', 'image_path' => $official24['MCC TAL 1 Thermal 2']['img']]);
}
// MCC TAL 2 (ID 15: 10.3.2.242)
$c = CctvDevice::find(15);
if ($c) {
    $c->update(['camera_name' => 'MCC TAL 2', 'camera_type' => 'Thermal', 'image_path' => $official24['MCC TAL 2']['img']]);
}
// MCC TAL 2 Thermal 1 (ID 16: 10.3.2.240)
$c = CctvDevice::find(16);
if ($c) {
    $c->update(['camera_name' => 'MCC TAL 2 Thermal 1', 'camera_type' => 'Thermal', 'image_path' => $official24['MCC TAL 2 Thermal 1']['img']]);
}
// MCC TAL 2 Thermal 2 (ID 17: 10.3.2.240)
$c = CctvDevice::find(17);
if ($c) {
    $c->update(['camera_name' => 'MCC TAL 2 Thermal 2', 'camera_type' => 'Thermal', 'image_path' => $official24['MCC TAL 2 Thermal 2']['img']]);
}
// Dump Hopper 3 (ID 63: 10.3.3.70)
$c = CctvDevice::find(63);
if ($c) {
    $c->update(['camera_name' => 'Dump Hopper 3', 'camera_type' => 'Thermal', 'image_path' => $official24['Dump Hopper 3']['img']]);
}
// Dump Hopper 4 (ID 64: 10.3.5.214)
$c = CctvDevice::find(64);
if ($c) {
    $c->update(['camera_name' => 'Dump Hopper 4', 'camera_type' => 'Thermal', 'image_path' => $official24['Dump Hopper 4']['img']]);
}
// Stockpile 1 TAL (ID 87: 10.3.2.232)
$c = CctvDevice::find(87);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 1 TAL', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 1 TAL']['img']]);
}
// Stockpile TLS 1 Thermal (ID 88: 10.3.2.219)
$c = CctvDevice::find(88);
if ($c) {
    $c->update(['camera_name' => 'Stockpile TLS 1 Thermal', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile TLS 1 Thermal']['img']]);
}
// Stockpile 2 TAL [1] (ID 89: 10.3.2.238)
$c = CctvDevice::find(89);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 2 TAL [1]', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 2 TAL [1]']['img']]);
}
// Stockpile 2 TAL Thermal [1] (ID 90: 10.3.2.237)
$c = CctvDevice::find(90);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 2 TAL Thermal [1]', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 2 TAL Thermal [1]']['img']]);
}
// Stockpile 2 TAL Thermal [2] (ID 91: 10.3.2.237)
$c = CctvDevice::find(91);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 2 TAL Thermal [2]', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 2 TAL Thermal [2]']['img']]);
}
// Stockpile 3 BANKO [1] (ID 92: 10.3.3.201)
$c = CctvDevice::find(92);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 3 BANKO [1]', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 3 BANKO [1]']['img']]);
}
// Stockpile 3 BANKO [2] (ID 93: 10.3.3.201)
$c = CctvDevice::find(93);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 3 BANKO [2]', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 3 BANKO [2]']['img']]);
}
// Stockpile 4 BANKO 1 (ID 94: 10.3.3.211)
$c = CctvDevice::find(94);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 4 BANKO 1', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 4 BANKO 1']['img']]);
}
// Stockpile 4 BANKO Thermal 1 (ID 95: 10.3.3.210)
$c = CctvDevice::find(95);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 4 BANKO Thermal 1', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 4 BANKO Thermal 1']['img']]);
}
// Stockpile 4 BANKO Thermal 2 (ID 96: 10.3.3.210)
$c = CctvDevice::find(96);
if ($c) {
    $c->update(['camera_name' => 'Stockpile 4 BANKO Thermal 2', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile 4 BANKO Thermal 2']['img']]);
}
// Stockpile LS DH4 (ID 100: 10.3.5.216)
$c = CctvDevice::find(100);
if ($c) {
    $c->update(['camera_name' => 'Stockpile LS DH4', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile LS DH4']['img']]);
}
// Stockpile LS DH4 [Thermal] (ID 101: 10.3.5.216)
$c = CctvDevice::find(101);
if ($c) {
    $c->update(['camera_name' => 'Stockpile LS DH4 [Thermal]', 'camera_type' => 'Thermal', 'image_path' => $official24['Stockpile LS DH4 [Thermal]']['img']]);
}
// Stockpile TLS 1 BW (Convert the 3rd duplicate SIMPANG 5 TAL, ID 33 / 34 / 35 in Excel or ID 33 in DB)
// Let's find one of the duplicate SIMPANG 5 TAL:
$simpang = CctvDevice::where('camera_name', 'SIMPANG 5 TAL')->orderBy('id', 'desc')->first();
if ($simpang) {
    $simpang->update([
        'camera_name' => 'Stockpile TLS 1 BW',
        'ip_address' => '10.3.2.236',
        'area_zone' => 'UPTE',
        'camera_type' => 'Thermal',
        'image_path' => $official24['Stockpile TLS 1 BW']['img'],
        'status' => 'Online',
        'last_checked' => '99%'
    ]);
} else {
    CctvDevice::create([
        'camera_name' => 'Stockpile TLS 1 BW',
        'ip_address' => '10.3.2.236',
        'area_zone' => 'UPTE',
        'camera_type' => 'Thermal',
        'image_path' => $official24['Stockpile TLS 1 BW']['img'],
        'status' => 'Online',
        'last_checked' => '99%'
    ]);
}

echo "--- AFTER UPDATE ---\n";
echo "Total cameras: " . CctvDevice::count() . "\n";
echo "Thermal cameras: " . CctvDevice::where('camera_type', 'Thermal')->count() . "\n";
echo "Biasa cameras: " . CctvDevice::where('camera_type', 'Biasa')->count() . "\n";

$thermals = CctvDevice::where('camera_type', 'Thermal')->get();
echo "\n--- LIST OF THERMAL CAMERAS IN DB ---\n";
foreach (array_keys($official24) as $idx => $expectedName) {
    $found = $thermals->firstWhere('camera_name', $expectedName);
    if ($found) {
        echo ($idx + 1) . ". [OK] {$found->camera_name} | {$found->ip_address} | {$found->image_path}\n";
    } else {
        echo ($idx + 1) . ". [MISSING] {$expectedName}\n";
    }
}

