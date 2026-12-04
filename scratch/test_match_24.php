<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::all();
echo "Total cameras in DB: " . $cams->count() . "\n";

$targetNames = [
    'Dump Hopper 3',
    'Stockpile 3 BANKO [1]',
    'Stockpile 3 BANKO [2]',
    'Dump Hopper 4',
    'Stockpile LS DH4',
    'Stockpile LS DH4 [Thermal]',
    'Gudang Handak TAL',
    'Gudang Handak TAL Thermal [1]',
    'Gudang Handak TAL Thermal [2]',
    'MCC TAL 1',
    'MCC TAL 1 Thermal 1',
    'MCC TAL 1 Thermal 2',
    'MCC TAL 2',
    'MCC TAL 2 Thermal 1',
    'MCC TAL 2 Thermal 2',
    'Stockpile 4 BANKO 1',
    'Stockpile 4 BANKO Thermal 1',
    'Stockpile 4 BANKO Thermal 2',
    'Stockpile 1 TAL',
    'Stockpile TLS 1 Thermal',
    'Stockpile TLS 1 BW',
    'Stockpile 2 TAL [1]',
    'Stockpile 2 TAL Thermal [1]',
    'Stockpile 2 TAL Thermal [2]',
];

foreach ($targetNames as $idx => $tName) {
    $found = CctvDevice::where('camera_name', $tName)->first();
    if ($found) {
        echo ($idx + 1) . ". EXACT MATCH: id={$found->id} | {$found->camera_name} | {$found->ip_address} | type={$found->camera_type}\n";
    } else {
        // try finding similar
        $similar = CctvDevice::where('camera_name', 'like', '%' . explode(' ', $tName)[0] . '%')->pluck('camera_name')->toArray();
        echo ($idx + 1) . ". NOT FOUND: {$tName}\n";
    }
}

