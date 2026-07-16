<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('taxe_id')->nullable()->constrained('taxes')->nullOnDelete();
            $table->string('reference');
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('unite')->default('unité');
            $table->decimal('prix_unitaire', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['entreprise_id', 'reference']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
