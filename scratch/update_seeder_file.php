<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\CctvDevice;

$devices = CctvDevice::all();
$output = "<?php\n\nnamespace Database\Seeders;\n\nuse Illuminate\Database\Seeder;\nuse App\Models\CctvDevice;\n\nclass CctvDeviceSeeder extends Seeder\n{\n    public function run(): void\n    {\n        CctvDevice::truncate();\n\n        \$devices = [\n";

foreach ($devices as $d) {
    $camName = addslashes($d->camera_name);
    $ip = addslashes($d->ip_address);
    $area = addslashes($d->area_zone);
    $model = $d->device_model ? "'" . addslashes($d->device_model) . "'" : "null";
    $type = addslashes($d->camera_type);
    $status = addslashes($d->status);
    $rate = addslashes($d->last_checked ?? '99%');
    $img = $d->image_path ? "'" . addslashes($d->image_path) . "'" : "null";

    $output .= "            ['camera_name' => '$camName', 'ip_address' => '$ip', 'area_zone' => '$area', 'device_model' => $model, 'camera_type' => '$type', 'status' => '$status', 'last_checked' => '$rate', 'image_path' => $img],\n";
}

$output .= "        ];\n\n        foreach (\$devices as \$device) {\n            CctvDevice::create(\$device);\n        }\n    }\n}\n";

file_put_contents('database/seeders/CctvDeviceSeeder.php', $output);
echo "Seeder updated successfully with " . $devices->count() . " devices!\n";

