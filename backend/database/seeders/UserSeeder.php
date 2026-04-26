<?php
// database/seeders/UserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::insert([
            [
                'nom' => 'Admin', 'prenom' => 'Principal',
                'email' => 'admin@example.com',
                'mot_de_passe' => Hash::make('password'),
                'role' => 'ADMIN', 'statut' => 'ACTIF',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'nom' => 'Benali', 'prenom' => 'Karim',
                'email' => 'manager@example.com',
                'mot_de_passe' => Hash::make('password'),
                'role' => 'MANAGER', 'statut' => 'ACTIF',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'nom' => 'Medjdoub', 'prenom' => 'Sara',
                'email' => 'formateur@example.com',
                'mot_de_passe' => Hash::make('password'),
                'role' => 'FORMATEUR', 'statut' => 'ACTIF',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'nom' => 'Haddad', 'prenom' => 'Yassine',
                'email' => 'user1@example.com',
                'mot_de_passe' => Hash::make('password'),
                'role' => 'USER', 'statut' => 'ACTIF',
                'created_at' => now(), 'updated_at' => now(),
            ],
            [
                'nom' => 'Boudiaf', 'prenom' => 'Amina',
                'email' => 'user2@example.com',
                'mot_de_passe' => Hash::make('password'),
                'role' => 'USER', 'statut' => 'ACTIF',
                'created_at' => now(), 'updated_at' => now(),
            ],
        ]);
    }
}