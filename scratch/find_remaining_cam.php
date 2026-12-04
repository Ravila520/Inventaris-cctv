<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
if (!file_exists($file)) {
    $file = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
}

$rows = \App\Services\SimpleExcelReader::read($file);
$groupRows = [12, 13, 14, 19, 20, 21, 22, 23, 24, 70, 71, 94, 95, 96, 97, 98, 99, 100, 101, 102, 103, 107, 108];

for ($i = 8; $i < count($rows); $i++) {
    if (in_array($i, $groupRows)) continue;
    $name = $rows[$i][0] ?? '';
    $ip = $rows[$i][1] ?? '';
    $area = $rows[$i][2] ?? '';
    if (stripos($name, 'thermal') !== false || stripos($name, 'ptz') !== false || stripos($name, 'stockpile') !== false || stripos($name, 'tls') !== false || stripos($name, 'tal') !== false || stripos($ip, '10.3.2.') !== false) {
        echo "Row $i | $name | $ip | $area\n";
    }
}

