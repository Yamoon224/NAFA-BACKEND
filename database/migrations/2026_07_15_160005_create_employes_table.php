<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->foreignId('departement_id')->nullable()->constrained('departements')->nullOnDelete();
            $table->foreignId('poste_id')->nullable()->constrained('postes')->nullOnDelete();
            $table->foreignId('manager_id')->nullable()->constrained('employes')->nullOnDelete();
            $table->string('matricule');
            $table->string('civilite')->nullable();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->date('date_naissance')->nullable();
            $table->text('adresse')->nullable();
            $table->date('date_embauche')->nullable();
            $table->enum('statut', ['actif', 'suspendu', 'sorti'])->default('actif');
            $table->decimal('solde_conge_jours', 6, 2)->default(0);
            $table->json('personnes_a_contacter')->nullable();
            $table->timestamps();

            $table->unique(['entreprise_id', 'matricule']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
