<?php
// database/seeders/TentativeSeeder.php

namespace Database\Seeders;

use App\Models\Tentative;
use Illuminate\Database\Seeder;

class TentativeSeeder extends Seeder
{
    public function run(): void
    {
        Tentative::insert([
            [
                'id_user' => 4, 'id_quiz' => 1,
                'date_debut' => now()->subHour(),
                'date_fin' => now()->subMinutes(40),
                'score_total' => 80.00,
                'temps_total_secondes' => 1200,
                'statut' => 'REUSSI',
                'numero_tentative' => 1,
            ],
            [
                'id_user' => 5, 'id_quiz' => 1,
                'date_debut' => now()->subHours(2),
                'date_fin' => now()->subHours(1)->subMinutes(30),
                'score_total' => 45.00,
                'temps_total_secondes' => 1800,
                'statut' => 'ECHOUE',
                'numero_tentative' => 1,
            ],
        ]);
    }
}