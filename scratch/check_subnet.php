<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::where('ip_address', 'LIKE', '10.3.2.%')->get();
foreach ($cams as $c) {
    echo "ID: {$c->id} | Name: {$c->camera_name} | IP: {$c->ip_address} | Area: {$c->area_zone}\n";
}

