<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$officialList = [
    ['no' => 1, 'name' => 'MCC TAL 01 Black White', 'ip' => '10.3.2.230', 'area' => 'Mine Control Center TAL 1', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 2, 'name' => 'MCC TAL 01 Thermal', 'ip' => '10.3.2.230', 'area' => 'Mine Control Center TAL 1', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 3, 'name' => 'MCC TAL 01 PTZ', 'ip' => '10.3.2.231', 'area' => 'Mine Control Center TAL 1', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 4, 'name' => 'MCC TAL 02 Black White', 'ip' => '10.3.2.240', 'area' => 'Mine Control Center TAL 2', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 5, 'name' => 'MCC TAL 02 Thermal', 'ip' => '10.3.2.240', 'area' => 'Mine Control Center TAL 2', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 6, 'name' => 'MCC TAL 02 PTZ', 'ip' => '10.3.2.242', 'area' => 'Mine Control Center TAL 2', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 7, 'name' => 'Stockpile TLS 1 Black White', 'ip' => '10.3.2.232', 'area' => 'Stockpile TLS 1', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 8, 'name' => 'Stockpile TLS 1 Thermal', 'ip' => '10.3.2.232', 'area' => 'Stockpile TLS 1', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 9, 'name' => 'Stockpile TLS 1 PTZ', 'ip' => '10.3.2.236', 'area' => 'Stockpile TLS 1', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 10, 'name' => 'Stockpile TLS 2 PTZ', 'ip' => '10.3.2.238', 'area' => 'Stockpile TLS 2', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 11, 'name' => 'Stockpile TLS 2 Black White', 'ip' => '10.3.2.237', 'area' => 'Stockpile TLS 2', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 12, 'name' => 'Stockpile TLS 2 Thermal', 'ip' => '10.3.2.237', 'area' => 'Stockpile TLS 2', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 13, 'name' => 'Stockpile 4 BANKO Thermal', 'ip' => '10.3.3.210', 'area' => 'Stockpile 4 BANKO', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 14, 'name' => 'Stockpile 4 BANKO Black White', 'ip' => '10.3.3.210', 'area' => 'Stockpile 4 BANKO', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 15, 'name' => 'Stockpile 4 BANKO PTZ', 'ip' => '10.3.3.211', 'area' => 'Stockpile 4 BANKO', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 16, 'name' => 'Dump Hopper 3 Black White', 'ip' => '10.3.3.201', 'area' => 'Dump Hopper 3', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 17, 'name' => 'Dump Hopper 3 Thermal', 'ip' => '10.3.3.201', 'area' => 'Dump Hopper 3', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 18, 'name' => 'DUMP Hopper 3 PTZ', 'ip' => '10.3.3.70', 'area' => 'Dump Hopper 3', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 19, 'name' => 'Dump Hopper 4 PTZ', 'ip' => '10.3.5.214', 'area' => 'Dump Hopper 4', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 20, 'name' => 'Dump Hopper 4 Black White', 'ip' => '10.3.5.216', 'area' => 'Dump Hopper 4', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 21, 'name' => 'Dump Hopper 4 Thermal', 'ip' => '10.3.5.216', 'area' => 'Dump Hopper 4', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 22, 'name' => 'Gudang Handak TAL Black white', 'ip' => '10.3.3.178', 'area' => 'Gudang Handak TAL', 'type' => 'Thermal', 'channel' => '1'],
    ['no' => 23, 'name' => 'Gudang Handak TAL Thermal', 'ip' => '10.3.3.178', 'area' => 'Gudang Handak TAL', 'type' => 'Thermal', 'channel' => '2'],
    ['no' => 24, 'name' => 'Gudang Handak TAL PTZ', 'ip' => '10.3.3.183', 'area' => 'Gudang Handak TAL', 'type' => 'Thermal', 'channel' => '1'],
];

echo "Simulating 24 camera configuration in DB...\n";
foreach ($officialList as $item) {
    echo "No {$item['no']}: {$item['name']} | IP: {$item['ip']} | Area: {$item['area']}\n";
}

