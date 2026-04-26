<?php
// database/seeders/CompetenceSeeder.php

namespace Database\Seeders;

use App\Models\Competence;
use Illuminate\Database\Seeder;

class CompetenceSeeder extends Seeder
{
    public function run(): void
    {
        Competence::insert([
            ['id_specialite' => 1, 'nom' => 'HTML/CSS', 'description' => 'Maîtrise du balisage et du style', 'created_at' => now(), 'updated_at' => now()],
            ['id_specialite' => 1, 'nom' => 'JavaScript', 'description' => 'Programmation côté client', 'created_at' => now(), 'updated_at' => now()],
            ['id_specialite' => 1, 'nom' => 'Laravel', 'description' => 'Framework PHP back-end', 'created_at' => now(), 'updated_at' => now()],
            ['id_specialite' => 2, 'nom' => 'Python', 'description' => 'Langage de base pour la data science', 'created_at' => now(), 'updated_at' => now()],
            ['id_specialite' => 2, 'nom' => 'Machine Learning', 'description' => 'Algorithmes supervisés et non supervisés', 'created_at' => now(), 'updated_at' => now()],
            ['id_specialite' => 3, 'nom' => 'TCP/IP', 'description' => 'Protocoles réseau fondamentaux', 'created_at' => now(), 'updated_at' => now()],
            ['id_specialite' => 3, 'nom' => 'Firewall & IDS', 'description' => 'Sécurité périmétrique', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}