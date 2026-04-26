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
        Schema::create('recommandation', function (Blueprint $table) {
        $table->increments('id_recommandation');

        $table->foreignId('id_user')
            ->constrained('utilisateur', 'id_user');

        $table->foreignId('id_competence')
            ->constrained('competence', 'id_competence');

        $table->decimal('taux_reussite', 5, 2);

        $table->text('suggestion');

        $table->foreignId('id_quiz_ia')
            ->nullable()
            ->constrained('quiz', 'id_quiz')
            ->nullOnDelete();

        $table->dateTime('date_creation')->useCurrent();

        $table->index('id_user');
        $table->index('id_competence');
    });

        DB::statement('ALTER TABLE recommandation ADD CONSTRAINT chk_recommandation_taux CHECK (taux_reussite BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recommandation');
    }
};
