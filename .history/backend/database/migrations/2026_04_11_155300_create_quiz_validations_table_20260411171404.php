<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quiz_validations', function (Blueprint $table) {
            $table->id('id_validation');
            $table->unsignedBigInteger('id_quiz');
            $table->unsignedBigInteger('id_manager');
            $table->enum('statut', ['APPROVED', 'REJECTED']);
            $table->text('commentaire')->nullable();
            $table->timestamp('date_validation')->nullable();
            $table->timestamps();

            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
            $table->foreign('id_manager')->references('id_user')->on('users')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_validations');
    }
};
