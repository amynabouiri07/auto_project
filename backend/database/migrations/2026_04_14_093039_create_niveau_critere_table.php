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
        Schema::create('niveau_criteres', function (Blueprint $table) {
    $table->increments('id_critere');

    $table->unsignedInteger('id_specialite');
    $table->foreign('id_specialite')
          ->references('id_specialite')->on('specialites')
          ->cascadeOnDelete();

    $table->integer('niveau');

    $table->decimal('score_min_requis', 5, 2);

    $table->integer('nb_quiz_requis')->default(1);

    $table->text('description')->nullable();

    $table->unique(['id_specialite', 'niveau'], 'uk_niveau');
});

        DB::statement('ALTER TABLE niveau_criteres ADD CONSTRAINT chk_niveau_criteres_score CHECK (score_min_requis BETWEEN 0 AND 100)');
        DB::statement('ALTER TABLE niveau_criteres ADD CONSTRAINT chk_niveau_criteres_niveau CHECK (niveau >= 1)');
        DB::statement('ALTER TABLE niveau_criteres ADD CONSTRAINT chk_niveau_criteres_nb_quiz CHECK (nb_quiz_requis >= 1)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('niveau_criteres');
    }
};
