<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->increments('id_question');
            $table->unsignedInteger('id_quiz');
            $table->unsignedInteger('id_competence');
            $table->text('enonce');
            $table->enum('type', ['QCM', 'VRAI_FAUX'])->default('QCM');
            $table->integer('difficulte');
            $table->decimal('poids_pourcentage', 5, 2);
            $table->integer('ordre')->default(1);
            $table->unique(['id_quiz', 'ordre']);
            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
            $table->foreign('id_competence')->references('id_competence')->on('competences')->cascadeOnDelete();

        });

        DB::statement('ALTER TABLE questions ADD CONSTRAINT chk_questions_difficulte CHECK (difficulte BETWEEN 0 AND 8)');
        DB::statement('ALTER TABLE questions ADD CONSTRAINT chk_questions_poids CHECK (poids_pourcentage BETWEEN 0 AND 30)');
    }

  public function down(): void
{
    Schema::dropIfExists('questions');
}
};
