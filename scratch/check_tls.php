<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

for ($i = 8; $i < 161; $i++) {
    $name = $rows[$i][0] ?? '';
    $ip = $rows[$i][1] ?? '';
    if (stripos($name, 'TLS') !== false || stripos($name, 'Stockpile') !== false) {
        echo "Row $i: $name | $ip\n";
    }
}

