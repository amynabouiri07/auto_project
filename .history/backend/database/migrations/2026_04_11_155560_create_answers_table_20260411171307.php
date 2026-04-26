<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id('id_answer');
            $table->unsignedBigInteger('id_question');
            $table->text('texte');
            $table->boolean('is_correct')->default(false);
            $table->timestamps();

            $table->foreign('id_question')->references('id_question')->on('questions')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
