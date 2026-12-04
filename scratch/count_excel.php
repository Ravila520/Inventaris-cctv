<?php
require 'vendor/autoload.php';

$file = 'C:/Users/ravi/Downloads/Recording Status Log_2026_10_20_12_27_54.xlsx';
if (!file_exists($file)) {
    $file = 'C:/Users/ravi/.gemini/antigravity/brain/40e5454b-c155-43d3-9d6b-ada00085ceab/.user_uploaded/media_1794277350552_80ea83e5.xlsx';
}

$rows = \App\Services\SimpleExcelReader::read($file);
echo "Rows count: " . count($rows) . "\n";
// Let's count data rows from row 8 to row 160:
$count = 0;
for ($i = 8; $i < count($rows); $i++) {
    $name = trim($rows[$i][0] ?? '');
    if (!empty($name)) {
        $count++;
    }
}
echo "Valid camera rows in Excel: $count\n";

