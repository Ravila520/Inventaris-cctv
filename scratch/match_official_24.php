<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$officialList = [
    ['no' => 1, 'name' => 'MCC TAL 01 Black White', 'ip' => '10.3.2.230', 'area' => 'Mine Control Center TAL 1', 'type' => 'Thermal'],
    ['no' => 2, 'name' => 'MCC TAL 01 Thermal', 'ip' => '10.3.2.230', 'area' => 'Mine Control Center TAL 1', 'type' => 'Thermal'],
    ['no' => 3, 'name' => 'MCC TAL 01 PTZ', 'ip' => '10.3.2.231', 'area' => 'Mine Control Center TAL 1', 'type' => 'PTZ'],
    ['no' => 4, 'name' => 'MCC TAL 02 Black White', 'ip' => '10.3.2.240', 'area' => 'Mine Control Center TAL 2', 'type' => 'Thermal'],
    ['no' => 5, 'name' => 'MCC TAL 02 Thermal', 'ip' => '10.3.2.240', 'area' => 'Mine Control Center TAL 2', 'type' => 'Thermal'],
    ['no' => 6, 'name' => 'MCC TAL 02 PTZ', 'ip' => '10.3.2.242', 'area' => 'Mine Control Center TAL 2', 'type' => 'PTZ'],
    ['no' => 7, 'name' => 'Stockpile TLS 1 Black White', 'ip' => '10.3.2.232', 'area' => 'Stockpile TLS 1', 'type' => 'Thermal'],
    ['no' => 8, 'name' => 'Stockpile TLS 1 Thermal', 'ip' => '10.3.2.232', 'area' => 'Stockpile TLS 1', 'type' => 'Thermal'],
    ['no' => 9, 'name' => 'Stockpile TLS 1 PTZ', 'ip' => '10.3.2.236', 'area' => 'Stockpile TLS 1', 'type' => 'PTZ'],
    ['no' => 10, 'name' => 'Stockpile TLS 2 PTZ', 'ip' => '10.3.2.238', 'area' => 'Stockpile TLS 2', 'type' => 'PTZ'],
    ['no' => 11, 'name' => 'Stockpile TLS 2 Black White', 'ip' => '10.3.2.237', 'area' => 'Stockpile TLS 2', 'type' => 'Thermal'],
    ['no' => 12, 'name' => 'Stockpile TLS 2 Thermal', 'ip' => '10.3.2.237', 'area' => 'Stockpile TLS 2', 'type' => 'Thermal'],
    ['no' => 13, 'name' => 'Stockpile 4 BANKO Thermal', 'ip' => '10.3.3.210', 'area' => 'Stockpile 4 BANKO', 'type' => 'Thermal'],
    ['no' => 14, 'name' => 'Stockpile 4 BANKO Black White', 'ip' => '10.3.3.210', 'area' => 'Stockpile 4 BANKO', 'type' => 'Thermal'],
    ['no' => 15, 'name' => 'Stockpile 4 BANKO PTZ', 'ip' => '10.3.3.211', 'area' => 'Stockpile 4 BANKO', 'type' => 'PTZ'],
    ['no' => 16, 'name' => 'Dump Hopper 3 Black White', 'ip' => '10.3.3.201', 'area' => 'Dump Hopper 3', 'type' => 'Thermal'],
    ['no' => 17, 'name' => 'Dump Hopper 3 Thermal', 'ip' => '10.3.3.201', 'area' => 'Dump Hopper 3', 'type' => 'Thermal'],
    ['no' => 18, 'name' => 'DUMP Hopper 3 PTZ', 'ip' => '10.3.3.70', 'area' => 'Dump Hopper 3', 'type' => 'PTZ'],
    ['no' => 19, 'name' => 'Dump Hopper 4 PTZ', 'ip' => '10.3.5.214', 'area' => 'Dump Hopper 4', 'type' => 'PTZ'],
    ['no' => 20, 'name' => 'Dump Hopper 4 Black White', 'ip' => '10.3.5.216', 'area' => 'Dump Hopper 4', 'type' => 'Thermal'],
    ['no' => 21, 'name' => 'Dump Hopper 4 Thermal', 'ip' => '10.3.5.216', 'area' => 'Dump Hopper 4', 'type' => 'Thermal'],
    ['no' => 22, 'name' => 'Gudang Handak TAL Black white', 'ip' => '10.3.3.178', 'area' => 'Gudang Handak TAL', 'type' => 'Thermal'],
    ['no' => 23, 'name' => 'Gudang Handak TAL Thermal', 'ip' => '10.3.3.178', 'area' => 'Gudang Handak TAL', 'type' => 'Thermal'],
    ['no' => 24, 'name' => 'Gudang Handak TAL PTZ', 'ip' => '10.3.3.183', 'area' => 'Gudang Handak TAL', 'type' => 'PTZ'],
];

echo "Checking matching in current DB:\n";
foreach ($officialList as $item) {
    $c = CctvDevice::where('ip_address', $item['ip'])->first();
    if ($c) {
        echo "Found for #{$item['no']} ({$item['name']}) -> ID: {$c->id} | {$c->camera_name} | {$c->ip_address}\n";
    } else {
        echo "MISSING in DB: #{$item['no']} ({$item['name']}) IP: {$item['ip']}\n";
    }
}

