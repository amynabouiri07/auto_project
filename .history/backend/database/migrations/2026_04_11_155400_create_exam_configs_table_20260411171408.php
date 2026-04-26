<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_configs', function (Blueprint $table) {
            $table->id('id_config');
            $table->unsignedBigInteger('id_quiz');
            $table->integer('nombre_questions');
            $table->integer('temps_limite');
            $table->enum('mode', ['FIXED', 'ADAPTIVE'])->default('FIXED');
            $table->float('score_minimum')->default(0);
            $table->unsignedBigInteger('created_by');
            $table->timestamps();

            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
            $table->foreign('created_by')->references('id_user')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_configs');
    }
};
