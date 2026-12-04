<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['username' => 'USER'],
            [
                'name' => 'USER',
                'password' => \Illuminate\Support\Facades\Hash::make('user123'),
            ]
        );

        $this->call(CctvDeviceSeeder::class);
    }
}
