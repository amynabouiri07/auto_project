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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id('id_quiz');
            $table->string('titre');
            $table->string('difficulte', 50);
            $table->integer('temps_limite');
            $table->enum('statut', ['DRAFT', 'PENDING', 'VALIDATED'])->default('DRAFT');
            $table->unsignedBigInteger('id_training')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('validated_by')->nullable();
            $table->timestamps();

            $table->foreign('id_training')->references('id_training')->on('trainings')->nullOnDelete();
            $table->foreign('created_by')->references('id_user')->on('users')->cascadeOnDelete();
            $table->foreign('validated_by')->references('id_user')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
