<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Incident;
use App\Models\Ticket;

class IncidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ticketIds = Ticket::pluck('id')->toArray();
        $severities = ['low', 'medium', 'high', 'critical'];

        for ($i = 1; $i <= 15; $i++) {
            Incident::create([
                'ticket_id' => $ticketIds[array_rand($ticketIds)],
                'title' => 'Incidente #' . $i,
                'description' => 'Descripción del incidente número ' . $i,
                'severity' => $severities[array_rand($severities)],
            ]);
        }
    }
}
