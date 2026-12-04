<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
if (!file_exists($file)) {
    $file = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
}

$rows = \App\Services\SimpleExcelReader::read($file);

for ($i = 8; $i < count($rows); $i++) {
    $name = $rows[$i][0] ?? '';
    $ip = $rows[$i][1] ?? '';
    $area = $rows[$i][2] ?? '';
    echo "$i | $name | $ip | $area\n";
}

