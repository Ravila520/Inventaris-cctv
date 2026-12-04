<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::where('camera_type', 'Thermal')->get();

foreach ($cams as $c) {
    if ($c->id == 7) {
        echo "Camera 7 (Derti PTZ DERMAGA) disimpan (foto asli crusher): {$c->image_path}\n";
        continue;
    }
    
    $fullPath = public_path($c->image_path);
    // Jika file 8KB (hitam) atau duplikat crusher Derti PTZ
    if (!file_exists($fullPath) || filesize($fullPath) <= 10000 || str_contains($c->image_path, 'cam_sync') || str_contains($c->image_path, 'cam_')) {
        $sampleIdx = (($c->id - 1) % 24) + 1;
        $sample = "images/cameras/cam_{$sampleIdx}.jpg";
        $c->image_path = $sample;
        $c->save();
        echo "Reset ID {$c->id} ({$c->camera_name}) -> {$sample}\n";
    }
}

echo "Selesai membersihkan gambar laporan!\n";

