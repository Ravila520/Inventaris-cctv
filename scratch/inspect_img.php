<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$files = glob(public_path('images/cameras/captures/*.jpg'));
echo "Total files in captures: " . count($files) . "\n";
$latest = public_path('images/cameras/captures/cam_26_1793847041.jpg');
if (file_exists($latest)) {
    echo "cam_26 file size: " . filesize($latest) . " bytes\n";
    $info = getimagesize($latest);
    echo "Dimensions: " . $info[0] . "x" . $info[1] . " | Mime: " . $info['mime'] . "\n";
}

