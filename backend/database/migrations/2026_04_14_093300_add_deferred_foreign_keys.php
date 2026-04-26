<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->foreign('id_formation')->references('id_formation')->on('formations')->cascadeOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialites')->cascadeOnDelete();
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->foreign('id_competence')->references('id_competence')->on('competences')->cascadeOnDelete();
        });

        Schema::table('quiz_validations', function (Blueprint $table) {
            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('quiz_validations', function (Blueprint $table) {
            $table->dropForeign(['id_quiz']);
        });

        Schema::table('questions', function (Blueprint $table) {
            $table->dropForeign(['id_competence']);
        });

        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropForeign(['id_formation']);
            $table->dropForeign(['id_specialite']);
        });
    }
};
