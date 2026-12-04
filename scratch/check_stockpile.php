<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$like = CctvDevice::where('camera_name', 'LIKE', '%Stockpile%')->get();
foreach ($like as $c) {
    echo $c->id . ' | ' . $c->camera_name . ' | ' . $c->ip_address . ' | ' . $c->camera_type . PHP_EOL;
}

