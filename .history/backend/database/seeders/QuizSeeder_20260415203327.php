backend/database/seeders/QuizSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class QuizSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('quizzes')->insert([
            [
                'titre' => 'Introduction à Python',
                'description' => 'Quiz de base pour les débutants en programmation Python.',
                'difficulte' => 1,
                'duree_minutes' => 30,
                'nb_questions_min' => 10,
                'statut' => 'DRAFT',
                'est_quiz_ia' => false,
                'id_formation' => null,
                'id_specialite' => 1,
                'created_by' => 1,
                'validated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'titre' => 'Algorithmes Avancés',
                'description' => 'Évaluation sur les structures de données et la complexité algorithmique.',
                'difficulte' => 3,
                'duree_minutes' => 45,
                'nb_questions_min' => 15,
                'statut' => 'EN_ATTENTE',
                'est_quiz_ia' => true,
                'id_formation' => 3,
                'id_specialite' => 2,
                'created_by' => 2,
                'validated_by' => null,
                'created_at' => $now->subDays(10),
                'updated_at' => $now->subDays(10),
            ],
            // Add more rows as needed...
        ]);
    }
}
