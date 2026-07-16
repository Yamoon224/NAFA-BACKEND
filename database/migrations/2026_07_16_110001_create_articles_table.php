<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->string('reference');
            $table->string('nom');
            $table->text('description')->nullable();
            $table->string('unite')->default('unité');
            $table->decimal('prix_achat', 12, 2)->default(0);
            $table->decimal('stock_actuel', 12, 2)->default(0);
            $table->decimal('seuil_reapprovisionnement', 12, 2)->nullable();
            $table->timestamps();

            $table->unique(['entreprise_id', 'reference']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
