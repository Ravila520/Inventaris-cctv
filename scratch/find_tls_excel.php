<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
if (!file_exists($file)) {
    $file = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
}

$rows = \App\Services\SimpleExcelReader::read($file);
echo "Total rows: " . count($rows) . "\n";
for ($i = 0; $i < count($rows); $i++) {
    $str = implode(' | ', $rows[$i]);
    if (stripos($str, 'Stockpile 1') !== false || stripos($str, 'TLS 1') !== false || stripos($str, '10.3.2.232') !== false || stripos($str, '10.3.2.236') !== false || stripos($str, '10.3.2.219') !== false) {
        echo "Row $i: $str\n";
    }
}

