<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempts', function (Blueprint $table) {
            $table->id('id_attempt');
            $table->unsignedBigInteger('id_user');
            $table->unsignedBigInteger('id_quiz');
            $table->timestamp('date_debut')->nullable();
            $table->timestamp('date_fin')->nullable();
            $table->float('score_total')->nullable();
            $table->enum('statut', ['IN_PROGRESS', 'COMPLETED', 'FAILED', 'PASSED'])->default('IN_PROGRESS');
            $table->integer('temps_total')->nullable();
            $table->timestamps();

            $table->foreign('id_user')->references('id_user')->on('users')->cascadeOnDelete();
            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempts');
    }
};
