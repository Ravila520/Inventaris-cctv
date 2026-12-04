<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$found = CctvDevice::whereIn('ip_address', ['10.3.2.232', '10.3.2.236'])->get();
echo 'Count: ' . $found->count() . PHP_EOL;
foreach ($found as $c) {
    echo $c->id . ' | ' . $c->camera_name . ' | ' . $c->ip_address . PHP_EOL;
}

if ($found->isEmpty()) {
    echo "Checking if there are any devices with IP starting with 10.3.2.23:\n";
    $like = CctvDevice::where('ip_address', 'LIKE', '10.3.2.23%')->get();
    foreach ($like as $c) {
        echo $c->id . ' | ' . $c->camera_name . ' | ' . $c->ip_address . PHP_EOL;
    }
}

