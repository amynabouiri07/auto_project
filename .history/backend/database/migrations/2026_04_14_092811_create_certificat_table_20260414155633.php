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
            Schema::create('certificat', function (Blueprint $table) {
        $table->increments('id_certificat');

        $table->foreignId('id_user')
            ->constrained('utilisateur', 'id_user')
            ->cascadeOnDelete();

        $table->foreignId('id_specialite')
            ->constrained('specialite', 'id_specialite')
            ->cascadeOnDelete();

        $table->integer('niveau');

        $table->string('reference', 50)->unique();

        $table->decimal('score_moyen', 5, 2);

        $table->dateTime('date_obtention')->useCurrent();

        $table->enum('statut', ['EN_ATTENTE', 'VALIDE', 'REFUSE'])
            ->default('EN_ATTENTE');
    });

        DB::statement('ALTER TABLE certificat ADD CONSTRAINT chk_certificat_score_moyen CHECK (score_moyen BETWEEN 0 AND 100)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificat');
    }
};
