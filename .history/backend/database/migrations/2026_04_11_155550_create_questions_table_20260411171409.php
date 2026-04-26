<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id('id_question');
            $table->unsignedBigInteger('id_quiz');
            $table->text('enonce');
            $table->enum('type', ['MULTIPLE_CHOICE', 'SINGLE_CHOICE', 'TEXT'])->default('TEXT');
            $table->float('points')->default(1);
            $table->timestamps();

            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
