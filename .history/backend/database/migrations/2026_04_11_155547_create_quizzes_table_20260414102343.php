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
         Schema::create('quiz', function (Blueprint $table) {
            $table->increments('id_quiz');
            $table->string('titre', 150);
            $table->text('description')->nullable();
            $table->integer('difficulte');
            $table->integer('duree_minutes');
            $table->integer('nb_questions_min')->default(5);
            $table->enum('statut', ['DRAFT', 'EN_ATTENTE', 'VALIDE', 'REFUSE'])->default('DRAFT');
            $table->boolean('est_quiz_ia')->default(false);
            $table->unsignedInteger('id_formation')->nullable();
            $table->unsignedInteger('id_specialite');
            $table->unsignedInteger('created_by')->comment('FK vers utilisateur (role = FORMATEUR)');
            $table->unsignedInteger('validated_by')->nullable()->comment('FK vers utilisateur (role = MANAGER)');
            $table->dateTime('date_creation')->useCurrent();

            $table->foreign('id_formation')->references('id_formation')->on('formation')->nullOnDelete();
            $table->foreign('id_specialite')->references('id_specialite')->on('specialite');
            $table->foreign('created_by')->references('id_user')->on('utilisateur');
            $table->foreign('validated_by')->references('id_user')->on('utilisateur');
            $table->index('statut', 'idx_statut');
            $table->index('id_specialite', 'idx_specialite');
            $table->index('created_by', 'idx_created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {}
};
