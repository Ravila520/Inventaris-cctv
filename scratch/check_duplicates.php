<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

// Let's check duplicate cameras in DB:
$names = CctvDevice::pluck('camera_name')->toArray();
$counts = array_count_values($names);
foreach ($counts as $name => $count) {
    if ($count > 1) {
        echo "Duplicate name ($count): $name\n";
    }
}

