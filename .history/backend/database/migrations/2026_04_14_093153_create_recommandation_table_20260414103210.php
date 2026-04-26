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
        Schema::create('recommandation', function (Blueprint $table) {
            $table->increments('id_recommandation');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_competence');
            $table->float('taux_reussite');
            $table->text('suggestion');
            $table->unsignedInteger('id_quiz_ia')->nullable()->comment('Quiz de remediation genere par IA');
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_user')->references('id_user')->on('utilisateur');
            $table->foreign('id_competence')->references('id_competence')->on('competence');
            $table->foreign('id_quiz_ia')->references('id_quiz')->on('quiz')->nullOnDelete();
            $table->index('id_user', 'idx_user');
            $table->index('id_competence', 'idx_competence');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommandation');
    }
};
