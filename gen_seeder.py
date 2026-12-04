import json, os

os.makedirs('C:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/database/seeders', exist_ok=True)
data = json.load(open('C:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/cameras.json'))
items = []
for d in data:
    name = d['camera_name'].replace("'", "\\'")
    ip = d['ip_address'].replace("'", "\\'")
    area = d['area_zone'].replace("'", "\\'")
    model = f"'{d['device_model'].replace('\'', '\\\'')}'" if d['device_model'] else 'null'
    cam_type = d['camera_type']
    status = d['status']
    checked = d['last_checked'].replace("'", "\\'")
    items.append(f"            ['camera_name' => '{name}', 'ip_address' => '{ip}', 'area_zone' => '{area}', 'device_model' => {model}, 'camera_type' => '{cam_type}', 'status' => '{status}', 'last_checked' => '{checked}']")

seeder_content = f"""<?php

namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;
use App\\Models\\CctvDevice;

class CctvDeviceSeeder extends Seeder
{{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {{
        CctvDevice::truncate();

        $devices = [
{',\n'.join(items)}
        ];

        foreach ($devices as $device) {{
            CctvDevice::create($device);
        }}
    }}
}}
"""

with open('C:/Users/ravi/.gemini/antigravity-ide/scratch/cctv-ticketing-laravel/database/seeders/CctvDeviceSeeder.php', 'w', encoding='utf-8') as f:
    f.write(seeder_content)

print("CctvDeviceSeeder.php created with 150 camera records!")
