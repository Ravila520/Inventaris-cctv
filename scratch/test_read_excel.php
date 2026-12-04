<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
$rows = \App\Services\SimpleExcelReader::read($file);

$bestRowIdx = null;
$bestColMap = [
    'name'   => null,
    'ip'     => null,
    'area'   => null,
    'type'   => null,
    'model'  => null,
    'status' => null,
    'rate'   => null,
];
$maxScore = 0;

foreach ($rows as $rIdx => $row) {
    $currentMap = [
        'name'   => null,
        'ip'     => null,
        'area'   => null,
        'type'   => null,
        'model'  => null,
        'status' => null,
        'rate'   => null,
    ];
    $score = 0;

    foreach ($row as $cIdx => $val) {
        $clean = strtolower(trim((string)$val));
        if (strlen($clean) > 35) continue;

        if (preg_match('/\b(ip|ip address|alamat ip)\b/i', $clean) || $clean === 'ip' || $clean === 'ip address' || $clean === 'alamat ip') {
            if ($currentMap['ip'] === null) {
                $currentMap['ip'] = $cIdx;
                $score += 4;
            }
        } elseif (preg_match('/\b(nama kamera|camera name|device name|nama perangkat)\b/i', $clean) || ($clean === 'nama' || $clean === 'kamera')) {
            if ($currentMap['name'] === null) {
                $currentMap['name'] = $cIdx;
                $score += 4;
            }
        } elseif (preg_match('/\b(lokasi|area|zone|wilayah|area zone)\b/i', $clean)) {
            if ($currentMap['area'] === null) {
                $currentMap['area'] = $cIdx;
                $score += 3;
            }
        } elseif (preg_match('/\b(tipe|type|tipe kamera|camera type)\b/i', $clean)) {
            if ($currentMap['type'] === null) {
                $currentMap['type'] = $cIdx;
                $score += 3;
            }
        } elseif (preg_match('/\b(model|perangkat|device model|spec)\b/i', $clean)) {
            if ($currentMap['model'] === null) {
                $currentMap['model'] = $cIdx;
                $score += 2;
            }
        } elseif (preg_match('/\b(status|kondisi|status operasional)\b/i', $clean)) {
            if ($currentMap['status'] === null) {
                $currentMap['status'] = $cIdx;
                $score += 3;
            }
        } elseif (preg_match('/\b(rate|uptime|recording rate)\b/i', $clean)) {
            if ($currentMap['rate'] === null) {
                $currentMap['rate'] = $cIdx;
                $score += 1;
            }
        }
    }

    if ($score >= 6 && $score > $maxScore) {
        $maxScore = $score;
        $bestRowIdx = $rIdx;
        $bestColMap = $currentMap;
    }
}

echo "Max Score: $maxScore\n";
echo "Best Row Idx: " . var_export($bestRowIdx, true) . "\n";
echo "Best Col Map: " . json_encode($bestColMap) . "\n";
