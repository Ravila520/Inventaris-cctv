<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\CctvController;
use Illuminate\Http\Request;

$controller = new CctvController();
$req = new Request();
$view = $controller->printReport($req);
$data = $view->getData();

echo "Print Report Thermal Cameras Count: " . $data['thermalCameras']->count() . "\n";
echo "Print Report Regular Cameras Count: " . $data['regularCameras']->count() . "\n";
echo "Total Count: " . $data['totalCount'] . "\n";

echo "\n--- FIRST 5 THERMAL CAMERAS IN REPORT ---\n";
for ($i = 0; $i < 5; $i++) {
    $c = $data['thermalCameras'][$i];
    echo ($i + 1) . ". " . $c->camera_name . " | " . $c->ip_address . "\n";
}

