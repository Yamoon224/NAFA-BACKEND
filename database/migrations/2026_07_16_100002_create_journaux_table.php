<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journaux', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('code', 10);
            $table->string('libelle');
            $table->enum('type', ['achats', 'ventes', 'banque', 'caisse', 'operations_diverses']);
            $table->timestamps();

            $table->unique(['entreprise_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journaux');
    }
};
