<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entreprises', function (Blueprint $table) {
            $table->id();
            $table->string('raison_sociale');
            $table->string('identifiant_legal')->nullable();
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->text('adresse')->nullable();
            $table->string('devise', 3)->default('XOF');
            $table->string('langue', 5)->default('fr');
            $table->string('fuseau_horaire')->default('UTC');
            $table->enum('statut', ['actif', 'suspendu', 'cloture'])->default('actif');
            $table->json('modules_actifs')->nullable();
            $table->unsignedInteger('limite_employes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entreprises');
    }
};
