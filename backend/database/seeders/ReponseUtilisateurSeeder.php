<?php
// database/seeders/ReponseUtilisateurSeeder.php

namespace Database\Seeders;

use App\Models\ReponseUtilisateur;
use Illuminate\Database\Seeder;

class ReponseUtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        // Tentative 1 (user 4, quiz 1)
        ReponseUtilisateur::insert([
            ['id_tentative' => 1, 'id_question' => 1, 'id_option_choisie' => 1, 'date_reponse' => now()],
            ['id_tentative' => 1, 'id_question' => 2, 'id_option_choisie' => 5, 'date_reponse' => now()],
            ['id_tentative' => 1, 'id_question' => 3, 'id_option_choisie' => 7, 'date_reponse' => now()],
        ]);

        // Tentative 2 (user 5, quiz 1)
        ReponseUtilisateur::insert([
            ['id_tentative' => 2, 'id_question' => 1, 'id_option_choisie' => 2, 'date_reponse' => now()],
            ['id_tentative' => 2, 'id_question' => 2, 'id_option_choisie' => 6, 'date_reponse' => now()],
        ]);
    }
}