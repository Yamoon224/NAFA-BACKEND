<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comptes_comptables', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('compte_parent_id')->nullable()->constrained('comptes_comptables')->nullOnDelete();
            $table->string('numero', 20);
            $table->string('libelle');
            $table->enum('type', ['actif', 'passif', 'charge', 'produit', 'tresorerie']);
            $table->timestamps();

            $table->unique(['entreprise_id', 'numero']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comptes_comptables');
    }
};
