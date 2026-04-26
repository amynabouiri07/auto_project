<?php
// database/seeders/NiveauCritereSeeder.php

namespace Database\Seeders;

use App\Models\NiveauCritere;
use Illuminate\Database\Seeder;

class NiveauCritereSeeder extends Seeder
{
    public function run(): void
    {
        // Spécialité 1 – Développement Web (6 niveaux)
        foreach (range(1, 6) as $n) {
            NiveauCritere::create([
                'id_specialite'    => 1,
                'niveau'           => $n,
                'score_min_requis' => 50 + ($n * 5),
                'nb_quiz_requis'   => $n <= 3 ? 1 : 2,
                'description'      => "Niveau $n – Dev Web",
            ]);
        }

        // Spécialité 2 – Data Science (5 niveaux)
        foreach (range(1, 5) as $n) {
            NiveauCritere::create([
                'id_specialite'    => 2,
                'niveau'           => $n,
                'score_min_requis' => 55 + ($n * 5),
                'nb_quiz_requis'   => 1,
                'description'      => "Niveau $n – Data Science",
            ]);
        }
    }
}