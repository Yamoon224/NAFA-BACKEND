<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('categorie_id')->nullable()->constrained('categories_ticket')->nullOnDelete();
            $table->foreignId('demandeur_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigne_a_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference');
            $table->string('sujet');
            $table->text('description')->nullable();
            $table->enum('priorite', ['basse', 'normale', 'haute', 'urgente'])->default('normale');
            $table->enum('statut', ['nouveau', 'en_cours', 'en_attente', 'resolu', 'cloture'])->default('nouveau');
            $table->enum('origine', ['interne', 'client'])->default('interne');
            $table->timestamp('ouvert_le');
            $table->timestamp('premiere_prise_en_charge_le')->nullable();
            $table->timestamp('mis_en_attente_le')->nullable();
            $table->unsignedInteger('temps_attente_minutes')->default(0);
            $table->timestamp('resolu_le')->nullable();
            $table->timestamp('cloture_le')->nullable();
            $table->unsignedTinyInteger('satisfaction_note')->nullable();
            $table->timestamps();

            $table->unique(['entreprise_id', 'reference']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
