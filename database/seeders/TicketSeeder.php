<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ticket;
use App\Models\User;

class TicketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userIds = User::pluck('id')->toArray();
        $statuses = ['open', 'in_progress', 'resolved', 'closed'];
        $priorities = ['low', 'medium', 'high', 'critical'];

        for ($i = 1; $i <= 20; $i++) {
            Ticket::create([
                'user_id' => $userIds[array_rand($userIds)],
                'title' => 'Ticket #' . $i,
                'description' => 'Descripción del ticket número ' . $i,
                'status' => $statuses[array_rand($statuses)],
                'priority' => $priorities[array_rand($priorities)],
            ]);
        }
    }
}
