<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feuilles_de_temps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->string('periode', 7);
            $table->decimal('heures_travaillees', 6, 2)->default(0);
            $table->decimal('heures_retard', 6, 2)->default(0);
            $table->decimal('heures_supplementaires', 6, 2)->default(0);
            $table->decimal('heures_absence', 6, 2)->default(0);
            $table->enum('statut', ['brouillon', 'soumise', 'validee'])->default('brouillon');
            $table->foreignId('valide_par_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('valide_le')->nullable();
            $table->timestamps();

            $table->unique(['employe_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feuilles_de_temps');
    }
};
