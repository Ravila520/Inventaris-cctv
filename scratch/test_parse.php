<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

$headerRowIdx = 7;
$colMap = [
    'name' => 0,
    'ip' => 1,
    'area' => 2,
    'type' => 3,
    'status' => null,
    'rate' => 10
];

echo "Simulating rows from " . ($headerRowIdx + 1) . " to " . count($rows) . ":\n";
$imported = 0;
for ($i = $headerRowIdx + 1; $i < count($rows); $i++) {
    $row = $rows[$i];
    $name = isset($colMap['name'], $row[$colMap['name']]) ? trim((string)$row[$colMap['name']]) : '';
    $ip = isset($colMap['ip'], $row[$colMap['ip']]) ? trim((string)$row[$colMap['ip']]) : '';
    $area = isset($colMap['area'], $row[$colMap['area']]) ? trim((string)$row[$colMap['area']]) : '';
    $rate = isset($colMap['rate'], $row[$colMap['rate']]) ? trim((string)$row[$colMap['rate']]) : '';

    if (empty($name) && empty($ip)) continue;
    if (in_array(strtolower($name), ['resource recording detailed log', 'basic information', 'no.', 'name']) || str_starts_with(strtolower($name), 'export time:')) {
        continue;
    }

    $rateNum = (float) rtrim($rate, '%');
    $status = (!empty($rate) && $rateNum <= 0) ? 'Offline' : 'Online';
    $type = (str_contains(strtolower($name), 'thermal') || str_contains(strtolower($name), 'ptz')) ? 'Thermal' : 'Biasa';

    $imported++;
    if ($imported <= 5) {
        echo "[$imported] Name: $name | IP: $ip | Area: $area | Type: $type | Status: $status | Rate: $rate\n";
    }
}
echo "Total cameras parsed: $imported\n";

