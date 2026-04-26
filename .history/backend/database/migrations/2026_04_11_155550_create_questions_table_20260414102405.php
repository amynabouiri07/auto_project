<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question', function (Blueprint $table) {
            $table->increments('id_question');
            $table->unsignedInteger('id_quiz');
            $table->unsignedInteger('id_competence');
            $table->text('enonce');
            $table->enum('type', ['QCM', 'VRAI_FAUX'])->default('QCM');
            $table->float('difficulte')->nullable();
            $table->float('poids_pourcentage');
            $table->integer('ordre')->default(1);

            $table->foreign('id_quiz')->references('id_quiz')->on('quiz')->cascadeOnDelete();
            $table->foreign('id_competence')->references('id_competence')->on('competence');
            $table->index('id_quiz', 'idx_quiz');
            $table->index('id_competence', 'idx_competence');
        });
    }

    public function down(): void
    {}
};
