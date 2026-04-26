<?php
// database/seeders/SpecialiteSeeder.php

namespace Database\Seeders;

use App\Models\Specialite;
use Illuminate\Database\Seeder;

class SpecialiteSeeder extends Seeder
{
    public function run(): void
    {
        Specialite::insert([
            ['nom' => 'Développement Web', 'description' => 'HTML, CSS, JS, PHP, frameworks', 'niveaux_max' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Data Science', 'description' => 'Python, ML, statistiques', 'niveaux_max' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['nom' => 'Réseaux & Sécurité', 'description' => 'Protocoles, firewalls, cybersécurité', 'niveaux_max' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}