<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
         Schema::create('quiz_validation', function (Blueprint $table) {
            $table->increments('id_validation');
            $table->unsignedInteger('id_quiz');
            $table->unsignedInteger('id_manager')->comment('FK vers users (role = MANAGER)');
            $table->text('commentaire')->nullable();
            $table->enum('decision', ['VALIDE', 'REFUSE']);
            $table->dateTime('date_validation')->useCurrent();
            $table->timestamps();
            $table->foreign('id_quiz')->references('id_quiz')->on('quizzes')->cascadeOnDelete();
            $table->foreign('id_manager')->references('id_user')->on('users')->cascadeOnDelete();
            $table->index('id_quiz', 'idx_quiz');
        });
    }

public function down(): void
{
    Schema::dropIfExists('quiz_validations');
}
};
