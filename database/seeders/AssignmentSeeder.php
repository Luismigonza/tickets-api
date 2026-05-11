<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Assignment;
use App\Models\User;
use App\Models\Device;

class AssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::pluck('id')->toArray();
        $deviceIds = Device::pluck('id')->toArray();

        for ($i = 0; $i < 10; $i++) {
            Assignment::create([
                'user_id' => $userIds[array_rand($userIds)],
                'device_id' => $deviceIds[array_rand($deviceIds)],
                'assigned_at' => now()->subDays(rand(1, 30)),
                'returned_at' => rand(0, 1) ? now()->subDays(rand(0, 5)) : null,
            ]);
        }
    }
}
