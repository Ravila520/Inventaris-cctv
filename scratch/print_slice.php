<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

for ($i = 90; $i <= 112; $i++) {
    echo "$i: " . json_encode($rows[$i]) . "\n";
}

