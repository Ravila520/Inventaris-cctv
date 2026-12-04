<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$devices = \App\Models\CctvDevice::orderBy('id')->get(['id', 'camera_name', 'ip_address', 'camera_type']);
foreach ($devices as $d) {
    echo "ID: {$d->id} | Name: '{$d->camera_name}' | IP: {$d->ip_address} | Type: {$d->camera_type}\n";
}
