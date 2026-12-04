<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

for ($i = 8; $i < 162; $i++) {
    if (!isset($rows[$i])) break;
    $line = implode(' | ', $rows[$i]);
    if (strpos($line, '232') !== false || strpos($line, '236') !== false || stripos($line, 'TLS 1') !== false || stripos($line, 'Stockpile 1') !== false) {
        echo "$i: $line\n";
    }
}

