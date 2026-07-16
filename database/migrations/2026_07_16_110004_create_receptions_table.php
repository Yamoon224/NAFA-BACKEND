<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('commande_id')->constrained('commandes')->cascadeOnDelete();
            $table->date('date_reception');
            $table->enum('statut', ['partielle', 'totale'])->default('partielle');
            $table->foreignId('recu_par_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('reception_lignes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reception_id')->constrained('receptions')->cascadeOnDelete();
            $table->foreignId('commande_ligne_id')->constrained('commande_lignes')->cascadeOnDelete();
            $table->decimal('quantite_recue', 12, 2);
            $table->boolean('conforme')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reception_lignes');
        Schema::dropIfExists('receptions');
    }
};
