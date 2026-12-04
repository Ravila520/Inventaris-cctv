<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
if (!file_exists($file)) {
    $file = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
}

$rows = \App\Services\SimpleExcelReader::read($file);
$mapped = [
    // Gudang Handak
    12, 13, 14,
    // MCC 1
    19, 20, 21,
    // MCC 2
    22, 23, 24,
    // DH 3 & SP 3
    70, 99, 100,
    // DH 4 & SP LS
    71, 107, 108,
    // SP 4
    101, 102, 103,
    // SP 2
    96, 97, 98,
    // SP 1
    94, 95
];

echo "Count of mapped: " . count($mapped) . "\n";
echo "Let's check row 94 and 95:\n";
echo "Row 94: " . json_encode($rows[94]) . "\n";
echo "Row 95: " . json_encode($rows[95]) . "\n";

// Let's check adjacent rows 91, 92, 93, 104, 105, 106, 109, 110:
foreach ([91, 92, 93, 104, 105, 106, 109, 110, 126] as $idx) {
    echo "Row $idx: " . $rows[$idx][0] . " | " . $rows[$idx][1] . "\n";
}

