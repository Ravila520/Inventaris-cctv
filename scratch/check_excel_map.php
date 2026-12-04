<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
if (!file_exists($file)) {
    $file = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
}

$rows = \App\Services\SimpleExcelReader::read($file);
$excelCams = [];
for ($i = 8; $i < count($rows); $i++) {
    $name = trim($rows[$i][0] ?? '');
    $ip = trim($rows[$i][1] ?? '');
    $area = trim($rows[$i][2] ?? '');
    if (!empty($name)) {
        $excelCams[] = ['row' => $i, 'name' => $name, 'ip' => $ip, 'area' => $area];
    }
}
echo "Total cameras in Excel: " . count($excelCams) . "\n";

// Let's check which ones match the 8 groups
$groupIndices = [
    // Gudang Handak TAL
    12 => 'Gudang HANDAK TAL',
    13 => 'Gudang HANDAK TAL [Thermal]',
    14 => 'Gudang HANDAK TAL [Thermal]',
    // MCC TAL 1
    19 => 'MCC TAL [1]',
    20 => 'MCC TAL [1] [Thermal]',
    21 => 'MCC TAL [1] [Thermal]',
    // MCC TAL 2
    22 => 'MCC TAL [2]',
    23 => 'MCC TAL [2] [Thermal]',
    24 => 'MCC TAL [2] [Thermal]',
    // Dump Hopper 3 & Stockpile 3 BANKO
    70 => 'Dump Hopper 3',
    99 => 'Stockpile 3 BANKO [1]',
    100 => 'Stockpile 3 BANKO [2]',
    // Dump Hopper 4 & Stockpile LS DH4
    71 => 'Dump Hopper 4',
    107 => 'Stockpile LS DH4',
    108 => 'Stockpile LS DH4 [Thermal]',
    // Stockpile 4 BANKO
    101 => 'Stockpile 4 BANKO [1]',
    102 => 'Stockpile 4 BANKO [2]',
    103 => 'Stockpile 4 BANKO [3]',
    // Stockpile 2 TAL
    96 => 'Stockpile 2 TAL [1]',
    97 => 'Stockpile 2 TAL [2]',
    98 => 'Stockpile 2 TAL [3]',
    // Stockpile 1 TAL / TLS 1
    94 => 'Stockpile 1 TAL [1]',
    95 => 'Stockpile 1 TAL [2]',
];

echo "Mapped count: " . count($groupIndices) . " (we need 24, here we have 23 from these rows)\n";

// What is the 24th?
// Could it be Stockpile 5 BANKO, Stockpile CHF SS8, Stockpile CHF SS8 [Thermal], or another one?
// Let's check the user list:
// 19. Stockpile 1 TAL
// 20. Stockpile TLS 1 Thermal
// 21. Stockpile TLS 1 BW
// 22. Stockpile 2 TAL [1]
// 23. Stockpile 2 TAL Thermal [1]
// 24. Stockpile 2 TAL Thermal [2]

