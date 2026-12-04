<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

echo "Total cameras in DB: " . CctvDevice::count() . "\n";
$all = CctvDevice::all();
foreach ($all as $c) {
    if (in_array($c->camera_name, [
        'Dump Hopper 3', 'Stockpile 3 BANKO [1]', 'Stockpile 3 BANKO [2]',
        'Dump Hopper 4', 'Stockpile LS DH4', 'Stockpile LS DH4 [Thermal]',
        'Gudang Handak TAL', 'Gudang HANDAK TAL', 'Gudang HANDAK TAL [Thermal]',
        'MCC TAL 1', 'MCC TAL [1]', 'MCC TAL [1] [Thermal]',
        'MCC TAL 2', 'MCC TAL [2]', 'MCC TAL [2] [Thermal]',
        'Stockpile 4 BANKO 1', 'Stockpile 4 BANKO [1]', 'Stockpile 4 BANKO [2]', 'Stockpile 4 BANKO [3]',
        'Stockpile 1 TAL', 'Stockpile 1 TAL [1]', 'Stockpile 1 TAL [2]', 'Stockpile TLS 1 Thermal', 'Stockpile TLS 1 BW',
        'Stockpile 2 TAL [1]', 'Stockpile 2 TAL [2]', 'Stockpile 2 TAL [3]', 'Stockpile 2 TAL Thermal [1]', 'Stockpile 2 TAL Thermal [2]'
    ])) {
        echo "ID: {$c->id} | Name: {$c->camera_name} | IP: {$c->ip_address} | Type: {$c->camera_type}\n";
    }
}

