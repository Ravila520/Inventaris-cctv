<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\CctvController;
use Illuminate\Http\Request;

$controller = new CctvController();
$req = new Request(['category' => 'thermal']);
$view = $controller->index($req);
$data = $view->getData();

echo "allCount: " . $data['allCount'] . "\n";
echo "regularCount: " . $data['regularCount'] . "\n";
echo "thermalCount: " . $data['thermalCount'] . "\n";
echo "Paginator count: " . $data['cameras']->count() . " / " . $data['cameras']->total() . "\n";

echo "\n--- CAMERAS RETURNED IN THERMAL TAB ---\n";
foreach ($data['cameras'] as $idx => $cam) {
    echo ($idx + 1) . ". " . $cam->camera_name . " | " . $cam->ip_address . " | " . $cam->camera_type . " | Img: " . ($cam->image_path ?: 'NO_IMG') . "\n";
}

