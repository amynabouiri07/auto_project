<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('tentative', function (Blueprint $table) {
            $table->increments('id_tentative');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_quiz');
            $table->dateTime('date_debut')->useCurrent();
            $table->dateTime('date_fin')->nullable();
            $table->float('score_total')->nullable();
            $table->integer('temps_total_secondes')->nullable();
            $table->enum('statut', ['EN_COURS', 'TERMINE', 'ECHOUE', 'REUSSI'])->default('EN_COURS');
            $table->integer('numero_tentative')->default(1);

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_quiz')->references('id_quiz')->on('quiz');
            $table->index('id_user', 'idx_user');
            $table->index('id_quiz', 'idx_quiz');
            $table->index('statut', 'idx_statut');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tentative');
    }
};
