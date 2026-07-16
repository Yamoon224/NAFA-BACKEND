<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conge_absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->enum('type', ['conge_paye', 'maladie', 'sans_solde', 'autre']);
            $table->date('date_debut');
            $table->date('date_fin');
            $table->decimal('nombre_jours', 6, 2);
            $table->text('motif')->nullable();
            $table->enum('statut', ['brouillon', 'soumis', 'valide_manager', 'valide_rh', 'refuse', 'annule'])
                ->default('brouillon');
            $table->foreignId('valide_par_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('valide_par_manager_at')->nullable();
            $table->foreignId('valide_par_rh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('valide_par_rh_at')->nullable();
            $table->text('motif_refus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conge_absences');
    }
};
