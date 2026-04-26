<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\QuizValidation;

class QuizValidationSeeder extends Seeder
{
    public function run(): void
    {
        QuizValidation::insert([
            ['id_quiz'=>1,'id_manager'=>2,'commentaire'=>'Bon quiz','decision'=>'VALIDE','date_validation'=>now(),'created_at'=>now(),'updated_at'=>now()],
            ['id_quiz'=>2,'id_manager'=>2,'commentaire'=>'Approuvé','decision'=>'VALIDE','date_validation'=>now(),'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}