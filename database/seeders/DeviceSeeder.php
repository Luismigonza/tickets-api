<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Device;

class DeviceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['pc', 'laptop', 'mobile', 'tablet', 'other'];
        $statuses = ['available', 'assigned', 'maintenance'];

        for ($i = 1; $i <= 10; $i++) {
            Device::create([
                'name' => 'Device ' . $i,
                'type' => $types[array_rand($types)],
                'serial_number' => 'SN-' . strtoupper(uniqid()),
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}
