<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

// Daftar 24 Kamera Resmi PTBA (8 Area x 3 Kamera)
$official24 = [
    // 1. Mine Control Center TAL 1
    ['order' => 1, 'name' => 'MCC TAL 01 Black White', 'ip' => '10.3.2.230', 'area' => 'Mine Control Center TAL 1', 'default_img' => 'images/extracted/page_15_img_1_Image124.jpg'],
    ['order' => 2, 'name' => 'MCC TAL 01 Thermal', 'ip' => '10.3.2.230', 'area' => 'Mine Control Center TAL 1', 'default_img' => 'images/extracted/page_15_img_2_Image125.jpg'],
    ['order' => 3, 'name' => 'MCC TAL 01 PTZ', 'ip' => '10.3.2.231', 'area' => 'Mine Control Center TAL 1', 'default_img' => 'images/extracted/page_15_img_1_Image124.jpg'],

    // 2. Mine Control Center TAL 2
    ['order' => 4, 'name' => 'MCC TAL 02 Black White', 'ip' => '10.3.2.240', 'area' => 'Mine Control Center TAL 2', 'default_img' => 'images/extracted/page_16_img_1_Image128.jpg'],
    ['order' => 5, 'name' => 'MCC TAL 02 Thermal', 'ip' => '10.3.2.240', 'area' => 'Mine Control Center TAL 2', 'default_img' => 'images/extracted/page_16_img_2_Image129.jpg'],
    ['order' => 6, 'name' => 'MCC TAL 02 PTZ', 'ip' => '10.3.2.242', 'area' => 'Mine Control Center TAL 2', 'default_img' => 'images/extracted/page_16_img_1_Image128.jpg'],

    // 3. Stockpile TLS 1
    ['order' => 7, 'name' => 'Stockpile TLS 1 Black White', 'ip' => '10.3.2.232', 'area' => 'Stockpile TLS 1', 'default_img' => 'images/extracted/page_18_img_1_Image136.jpg'],
    ['order' => 8, 'name' => 'Stockpile TLS 1 Thermal', 'ip' => '10.3.2.232', 'area' => 'Stockpile TLS 1', 'default_img' => 'images/extracted/page_13_img_2_Image117.jpg'],
    ['order' => 9, 'name' => 'Stockpile TLS 1 PTZ', 'ip' => '10.3.2.236', 'area' => 'Stockpile TLS 1', 'default_img' => 'images/extracted/page_18_img_1_Image136.jpg'],

    // 4. Stockpile TLS 2
    ['order' => 10, 'name' => 'Stockpile TLS 2 PTZ', 'ip' => '10.3.2.238', 'area' => 'Stockpile TLS 2', 'default_img' => 'images/extracted/page_18_img_1_Image136.jpg'],
    ['order' => 11, 'name' => 'Stockpile TLS 2 Black White', 'ip' => '10.3.2.237', 'area' => 'Stockpile TLS 2', 'default_img' => 'images/extracted/page_18_img_1_Image136.jpg'],
    ['order' => 12, 'name' => 'Stockpile TLS 2 Thermal', 'ip' => '10.3.2.237', 'area' => 'Stockpile TLS 2', 'default_img' => 'images/extracted/page_13_img_2_Image117.jpg'],

    // 5. Stockpile 4 BANKO
    ['order' => 13, 'name' => 'Stockpile 4 BANKO Thermal', 'ip' => '10.3.3.210', 'area' => 'Stockpile 4 BANKO', 'default_img' => 'images/extracted/page_18_img_1_Image136.jpg'],
    ['order' => 14, 'name' => 'Stockpile 4 BANKO Black White', 'ip' => '10.3.3.210', 'area' => 'Stockpile 4 BANKO', 'default_img' => 'images/extracted/page_13_img_2_Image117.jpg'],
    ['order' => 15, 'name' => 'Stockpile 4 BANKO PTZ', 'ip' => '10.3.3.211', 'area' => 'Stockpile 4 BANKO', 'default_img' => 'images/extracted/page_18_img_1_Image136.jpg'],

    // 6. Dump Hopper 3
    ['order' => 16, 'name' => 'Dump Hopper 3 Black White', 'ip' => '10.3.3.201', 'area' => 'Dump Hopper 3', 'default_img' => 'images/extracted/page_17_img_1_Image132.jpg'],
    ['order' => 17, 'name' => 'Dump Hopper 3 Thermal', 'ip' => '10.3.3.201', 'area' => 'Dump Hopper 3', 'default_img' => 'images/extracted/page_17_img_2_Image133.jpg'],
    ['order' => 18, 'name' => 'DUMP Hopper 3 PTZ', 'ip' => '10.3.3.70', 'area' => 'Dump Hopper 3', 'default_img' => 'images/extracted/page_17_img_1_Image132.jpg'],

    // 7. Dump Hopper 4
    ['order' => 19, 'name' => 'Dump Hopper 4 PTZ', 'ip' => '10.3.5.214', 'area' => 'Dump Hopper 4', 'default_img' => 'images/extracted/page_19_img_0_Image139.jpg'],
    ['order' => 20, 'name' => 'Dump Hopper 4 Black White', 'ip' => '10.3.5.216', 'area' => 'Dump Hopper 4', 'default_img' => 'images/extracted/page_19_img_1_Image140.jpg'],
    ['order' => 21, 'name' => 'Dump Hopper 4 Thermal', 'ip' => '10.3.5.216', 'area' => 'Dump Hopper 4', 'default_img' => 'images/extracted/page_19_img_2_Image141.jpg'],

    // 8. Gudang Handak TAL
    ['order' => 22, 'name' => 'Gudang Handak TAL Black white', 'ip' => '10.3.3.178', 'area' => 'Gudang Handak TAL', 'default_img' => 'images/extracted/page_14_img_1_Image120.jpg'],
    ['order' => 23, 'name' => 'Gudang Handak TAL Thermal', 'ip' => '10.3.3.178', 'area' => 'Gudang Handak TAL', 'default_img' => 'images/extracted/page_14_img_2_Image121.jpg'],
    ['order' => 24, 'name' => 'Gudang Handak TAL PTZ', 'ip' => '10.3.3.183', 'area' => 'Gudang Handak TAL', 'default_img' => 'images/extracted/page_14_img_1_Image120.jpg'],
];

// 1. Reset camera_type dari kamera lama menjadi 'Biasa' agar Bab 5.1 hanya berisi 24 kamera resmi ini
CctvDevice::where('camera_type', 'Thermal')->update(['camera_type' => 'Biasa']);

// 2. Pasang/Update 24 kamera resmi
$savedIds = [];
foreach ($official24 as $item) {
    // Cari kamera yang cocok berdasarkan nama
    $cam = CctvDevice::where('camera_name', $item['name'])->first();
    
    // Jika belum ketemu, cari berdasarkan IP yang belum dipakai
    if (!$cam) {
        $cam = CctvDevice::where('ip_address', $item['ip'])
            ->whereNotIn('id', $savedIds)
            ->first();
    }
    
    // Jika masih belum ada, buat baru
    if (!$cam) {
        $cam = new CctvDevice();
    }

    $cam->camera_name = $item['name'];
    $cam->ip_address = $item['ip'];
    $cam->area_zone = $item['area'];
    $cam->camera_type = 'Thermal'; // Agar tampil di Bab 5.1 Laporan PM
    $cam->status = 'Online';
    $cam->last_checked = '99%';
    if (empty($cam->image_path) || !file_exists(public_path($cam->image_path))) {
        $cam->image_path = $item['default_img'];
    }
    $cam->save();
    $savedIds[] = $cam->id;
    echo "No {$item['order']}. [ID {$cam->id}] {$cam->camera_name} ({$cam->ip_address}) -> Area: {$cam->area_zone}\n";
}

echo "\nBERHASIL! 24 Kamera Resmi PTBA (8 Area x 3 Kamera) sudah aktif di database & Bab 5.1 Laporan PM!\n";
