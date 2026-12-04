<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::where('camera_name', 'LIKE', '%MCC TAL 01%')->get();
foreach ($cams as $c) {
    echo "{$c->id} | {$c->camera_name} | {$c->image_path} | Size: " . (file_exists(public_path($c->image_path)) ? filesize(public_path($c->image_path)) : 'NOT FOUND') . "\n";
}

