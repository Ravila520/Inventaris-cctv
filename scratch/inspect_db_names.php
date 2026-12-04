<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$keywords = ['Gudang', 'MCC', 'Stockpile 4', 'Stockpile 1', 'TLS 1', 'Stockpile 2'];
foreach ($keywords as $kw) {
    echo "=== Searching for '$kw' ===\n";
    $results = CctvDevice::where('camera_name', 'like', "%$kw%")->orWhere('ip_address', 'like', "%$kw%")->get();
    foreach ($results as $r) {
        echo "id={$r->id} | name='{$r->camera_name}' | ip='{$r->ip_address}' | area='{$r->area_zone}' | type='{$r->camera_type}'\n";
    }
}

