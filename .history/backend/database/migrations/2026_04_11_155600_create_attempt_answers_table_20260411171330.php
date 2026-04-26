<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempt_answers', function (Blueprint $table) {
            $table->unsignedBigInteger('id_attempt');
            $table->unsignedBigInteger('id_question');
            $table->unsignedBigInteger('id_answer')->nullable();
            $table->text('reponse_texte')->nullable();
            $table->float('score_obtenu')->nullable();
            $table->integer('temps_reponse')->nullable();
            $table->timestamps();

            $table->primary(['id_attempt', 'id_question']);
            $table->foreign('id_attempt')->references('id_attempt')->on('attempts')->cascadeOnDelete();
            $table->foreign('id_question')->references('id_question')->on('questions')->cascadeOnDelete();
            $table->foreign('id_answer')->references('id_answer')->on('answers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_answers');
    }
};
