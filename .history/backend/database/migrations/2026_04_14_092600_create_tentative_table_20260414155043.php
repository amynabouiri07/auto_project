<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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

    $table->foreignId('id_user')
          ->constrained('utilisateur', 'id_user')
          ->cascadeOnDelete();

    $table->foreignId('id_quiz')
          ->constrained('quiz', 'id_quiz')
          ->cascadeOnDelete();

    $table->dateTime('date_debut')->useCurrent();
    $table->dateTime('date_fin')->nullable();

    $table->float('score_total')->nullable();
    $table->integer('temps_total_secondes')->nullable();

    $table->enum('statut', ['EN_COURS', 'TERMINE', 'ECHOUE', 'REUSSI'])
          ->default('EN_COURS');

    $table->integer('numero_tentative')->default(1);
});

        DB::statement('ALTER TABLE tentative ADD CONSTRAINT chk_tentative_score_total CHECK (score_total BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tentative');
    }
};
