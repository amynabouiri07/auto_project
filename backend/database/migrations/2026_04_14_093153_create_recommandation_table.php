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
        Schema::create('recommandations', function (Blueprint $table) {
        $table->increments('id_recommandation');

        $table->unsignedInteger('id_user');
        $table->foreign('id_user')
            ->references('id_user')->on('users');

        $table->unsignedInteger('id_competence');
        $table->foreign('id_competence')
            ->references('id_competence')->on('competences');

        $table->decimal('taux_reussite', 5, 2);

        $table->text('suggestion');

        $table->unsignedInteger('id_quiz_ia')->nullable();
        $table->foreign('id_quiz_ia')
            ->references('id_quiz')->on('quizzes')
            ->nullOnDelete();

        $table->dateTime('date_creation')->useCurrent();

        $table->index('id_user');
        $table->index('id_competence');
    });

        DB::statement('ALTER TABLE recommandations ADD CONSTRAINT chk_recommandations_taux CHECK (taux_reussite BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommandations');
    }
};
