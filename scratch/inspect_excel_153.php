<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

for ($i = 8; $i < 162; $i++) {
    if (!isset($rows[$i])) break;
    $r = $rows[$i];
    $name = $r[0] ?? '';
    $ip = $r[1] ?? '';
    $area = $r[2] ?? '';
    echo "$i: Name='$name' | IP='$ip' | Area='$area'\n";
}

