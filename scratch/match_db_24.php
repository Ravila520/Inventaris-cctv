<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$userList = [
    "Dump Hopper 3",
    "Stockpile 3 BANKO [1]",
    "Stockpile 3 BANKO [2]",
    "Dump Hopper 4",
    "Stockpile LS DH4",
    "Stockpile LS DH4 [Thermal]",
    "Gudang Handak TAL",
    "Gudang Handak TAL Thermal [1]",
    "Gudang Handak TAL Thermal [2]",
    "MCC TAL 1",
    "MCC TAL 1 Thermal 1",
    "MCC TAL 1 Thermal 2",
    "MCC TAL 2",
    "MCC TAL 2 Thermal 1",
    "MCC TAL 2 Thermal 2",
    "Stockpile 4 BANKO 1",
    "Stockpile 4 BANKO Thermal 1",
    "Stockpile 4 BANKO Thermal 2",
    "Stockpile 1 TAL",
    "Stockpile TLS 1 Thermal",
    "Stockpile TLS 1 BW",
    "Stockpile 2 TAL [1]",
    "Stockpile 2 TAL Thermal [1]",
    "Stockpile 2 TAL Thermal [2]",
];

echo "All DB count: " . CctvDevice::count() . "\n";

// Let's see which cameras currently in DB correspond to the 24
$cams = CctvDevice::all();
foreach ($cams as $c) {
    if (
        str_contains($c->camera_name, 'Dump Hopper 3') ||
        str_contains($c->camera_name, 'Dump Hopper 4') ||
        str_contains($c->camera_name, 'HANDAK') ||
        str_contains($c->camera_name, 'Handak') ||
        str_contains($c->camera_name, 'MCC TAL [1]') ||
        str_contains($c->camera_name, 'MCC TAL [2]') ||
        str_contains($c->camera_name, 'MCC TAL 1') ||
        str_contains($c->camera_name, 'MCC TAL 2') ||
        str_contains($c->camera_name, 'Stockpile 1 TAL') ||
        str_contains($c->camera_name, 'Stockpile 2 TAL') ||
        str_contains($c->camera_name, 'Stockpile 3 BANKO') ||
        str_contains($c->camera_name, 'Stockpile 4 BANKO') ||
        str_contains($c->camera_name, 'Stockpile LS DH4') ||
        str_contains($c->camera_name, 'TLS 1')
    ) {
        echo "ID: {$c->id} | Name: '{$c->camera_name}' | IP: {$c->ip_address} | Type: {$c->camera_type} | Rate: {$c->last_checked}\n";
    }
}

