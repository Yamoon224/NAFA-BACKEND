<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bulletins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->string('periode', 7);
            $table->decimal('salaire_brut', 12, 2)->default(0);
            $table->decimal('total_primes', 12, 2)->default(0);
            $table->decimal('total_retenues', 12, 2)->default(0);
            $table->decimal('salaire_net', 12, 2)->default(0);
            $table->string('chemin_fichier')->nullable();
            $table->timestamp('genere_le')->nullable();
            $table->timestamps();

            $table->unique(['employe_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bulletins');
    }
};
