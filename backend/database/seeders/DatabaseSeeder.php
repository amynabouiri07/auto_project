<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SpecialiteSeeder::class,
            CompetenceSeeder::class,
            NiveauCritereSeeder::class,
            FormationSeeder::class,
            FormateurSpecialiteSeeder::class,
            UtilisateurSpecialiteSeeder::class,
            QuizSeeder::class,
            QuestionSeeder::class,
            OptionReponseSeeder::class,
            TentativeSeeder::class,
            ReponseUtilisateurSeeder::class,
            QuizValidationSeeder::class,
            CertificatSeeder::class,
            ParametreRecommandationSeeder::class,
            RecommandationSeeder::class,
        ]);
    }
}