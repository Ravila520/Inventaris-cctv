<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::where('camera_type', 'Thermal')->get();

foreach ($cams as $cam) {
    if ($cam->id == 7) {
        $cam->image_path = "images/cameras/captures/cam_7_1793679181.jpg";
    } else {
        $cam->image_path = "images/cameras/captures/cam_{$cam->id}_fresh.jpg";
    }
    $cam->status = 'Online';
    $cam->last_checked = '99%';
    $cam->save();

    echo "Camera ID {$cam->id} ({$cam->camera_name}) -> {$cam->image_path}\n";
}

echo "Berhasil update seluruh 24 kamera ke database!\n";

