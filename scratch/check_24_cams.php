<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$ips = [
    '10.3.2.230', '10.3.2.231', '10.3.2.240', '10.3.2.242', 
    '10.3.2.232', '10.3.2.236', '10.3.2.237', '10.3.2.238', 
    '10.3.3.210', '10.3.3.211', '10.3.3.201', '10.3.3.70', '10.3.1.70', 
    '10.3.5.214', '10.3.5.216', '10.3.3.178', '10.3.3.183'
];

$found = CctvDevice::whereIn('ip_address', $ips)->get();
echo "Found " . $found->count() . " devices matching IPs:\n";
foreach ($found as $c) {
    echo "ID: {$c->id} | Name: {$c->camera_name} | IP: {$c->ip_address} | Type: {$c->camera_type} | Ch: {$c->channel} | Loc: {$c->location}\n";
}

