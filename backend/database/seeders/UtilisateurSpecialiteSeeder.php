<?php
// database/seeders/UtilisateurSpecialiteSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UtilisateurSpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('utilisateur_specialites')->insert([
            ['id_user' => 4, 'id_specialite' => 1, 'niveau_actuel' => 2, 'progression_pourcentage' => 35.50, 'date_inscription' => now()],
            ['id_user' => 4, 'id_specialite' => 2, 'niveau_actuel' => 1, 'progression_pourcentage' => 10.00, 'date_inscription' => now()],
            ['id_user' => 5, 'id_specialite' => 1, 'niveau_actuel' => 1, 'progression_pourcentage' => 5.00, 'date_inscription' => now()],
        ]);
    }
}