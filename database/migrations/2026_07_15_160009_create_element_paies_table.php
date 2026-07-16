<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('element_paies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->enum('type', ['salaire_base', 'prime', 'retenue']);
            $table->string('libelle');
            $table->decimal('montant', 12, 2);
            $table->string('periode', 7);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('element_paies');
    }
};
