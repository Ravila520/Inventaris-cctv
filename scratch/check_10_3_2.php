<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$cams = CctvDevice::where('ip_address', 'like', '10.3.2.%')->get();
foreach ($cams as $c) {
    echo "id={$c->id} | name='{$c->camera_name}' | ip='{$c->ip_address}' | area='{$c->area_zone}'\n";
}

