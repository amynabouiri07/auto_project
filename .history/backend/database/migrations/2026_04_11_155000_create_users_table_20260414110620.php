<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('users', function (Blueprint ) {
            ->increments('id_user');
            ->string('nom');
            ->string('prenom');
            ->string('email')->unique();
            ->string('mot_de_passe',8);
            ->enum('role', ['ADMIN', 'MANAGER', 'FORMATEUR', 'USER'])->default('USER');
            ->enum('statut', ['ACTIF', 'BLOQUE', 'SUPPRIME'])->default('ACTIF');
            ->dateTime('created_at')->useCurrent();
            ->dateTime('updated_at')->nullable();
            ->unique('email', 'uk_utilisateur_email');
            ->index('role', 'idx_role');
            ->index('statut', 'idx_statut');
            ->index('email', 'idx_email');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        DB::statement('ALTER TABLE utilisateur MODIFY updated_at DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP');

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
        Schema::enableForeignKeyConstraints();
    }
};
