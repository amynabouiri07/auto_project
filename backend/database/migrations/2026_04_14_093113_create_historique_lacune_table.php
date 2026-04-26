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
        Schema::create('historique_lacunes', function (Blueprint $table) {
            $table->increments('id_lacune');

            $table->unsignedInteger('id_user');
            $table->foreign('id_user')
                ->references('id_user')->on('users')
                ->cascadeOnDelete();

            $table->unsignedInteger('id_competence');
            $table->foreign('id_competence')
                ->references('id_competence')->on('competences')
                ->cascadeOnDelete();

            $table->unsignedInteger('id_tentative');
            $table->foreign('id_tentative')
                ->references('id_tentative')->on('tentatives')
                ->cascadeOnDelete();

            $table->decimal('taux_reussite', 5, 2);

            $table->dateTime('date_detection')->useCurrent();

            $table->index(['id_user', 'id_competence'], 'idx_user_competence');
        });

        DB::statement('ALTER TABLE historique_lacunes ADD CONSTRAINT chk_historique_lacunes_taux CHECK (taux_reussite BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historique_lacunes');
    }
};
