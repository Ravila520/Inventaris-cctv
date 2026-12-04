<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$testCams = [
    ["name" => "Dump Hopper 3", "dbName" => "DUMP Hopper 3 PTZ", "ip" => "10.3.3.70"],
    ["name" => "Stockpile 3 BANKO [1]", "dbName" => "Dump Hopper 3 Black White", "ip" => "10.3.3.201"],
    ["name" => "Stockpile 3 BANKO [2]", "dbName" => "Dump Hopper 3 Thermal", "ip" => "10.3.3.201"],
    ["name" => "Dump Hopper 4", "dbName" => "Dump Hopper 4 PTZ", "ip" => "10.3.5.214"],
    ["name" => "Stockpile LS DH4", "dbName" => "Dump Hopper 4 Black White", "ip" => "10.3.5.216"],
    ["name" => "Stockpile LS DH4 [Thermal]", "dbName" => "Dump Hopper 4 Thermal", "ip" => "10.3.5.216"],
    ["name" => "Gudang Handak TAL", "dbName" => "Gudang Handak TAL Black white", "ip" => "10.3.3.178"],
    ["name" => "Gudang Handak TAL Thermal [1]", "dbName" => "Gudang Handak TAL Thermal", "ip" => "10.3.3.178"],
    ["name" => "Gudang Handak TAL Thermal [2]", "dbName" => "Gudang Handak TAL PTZ", "ip" => "10.3.3.183"],
    ["name" => "MCC TAL 1", "dbName" => "MCC TAL 01 Black White", "ip" => "10.3.2.230"],
];

foreach ($testCams as $tc) {
    $found = \App\Models\CctvDevice::where('camera_name', $tc['dbName'])->first();
    if ($found) {
        echo "✅ Match: {$tc['name']} -> DB ID {$found->id} ('{$found->camera_name}', IP {$found->ip_address})\n";
    } else {
        echo "❌ NOT FOUND: {$tc['dbName']}\n";
    }
}

