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
        Schema::create('niveau_critere', function (Blueprint $table) {
    $table->increments('id_critere');

    $table->foreignId('id_specialite')
          ->constrained('specialite', 'id_specialite')
          ->cascadeOnDelete();

    $table->integer('niveau');

    $table->decimal('score_min_requis', 5, 2);

    $table->integer('nb_quiz_requis')->default(1);

    $table->text('description')->nullable();

    $table->unique(['id_specialite', 'niveau'], 'uk_niveau');
});

        DB::statement('ALTER TABLE niveau_critere ADD CONSTRAINT chk_niveau_critere_score CHECK (score_min_requis BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveau_critere');
    }
};
