<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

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

echo "User list count: " . count($userList) . "\n";

$excelNames = [];
for ($i = 8; $i < 161; $i++) {
    $excelNames[$i] = [
        'name' => $rows[$i][0] ?? '',
        'ip' => $rows[$i][1] ?? '',
        'area' => $rows[$i][2] ?? '',
    ];
}

// Check which user names match excel names
foreach ($userList as $uName) {
    $found = [];
    foreach ($excelNames as $idx => $ex) {
        if (strcasecmp($ex['name'], $uName) === 0) {
            $found[] = "[$idx] {$ex['name']} ({$ex['ip']})";
        }
    }
    if (!empty($found)) {
        echo "MATCH: '$uName' => " . implode(', ', $found) . "\n";
    } else {
        echo "NOT EXACT: '$uName'\n";
    }
}

