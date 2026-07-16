<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pointages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entreprise_id')->constrained('entreprises')->cascadeOnDelete();
            $table->foreignId('employe_id')->constrained('employes')->cascadeOnDelete();
            $table->foreignId('site_id')->nullable()->constrained('sites')->nullOnDelete();
            $table->enum('type', ['entree', 'sortie']);
            $table->timestamp('horodatage');
            $table->enum('source', ['bouton', 'qr_code', 'geolocalisation', 'badgeuse'])->default('bouton');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('hors_perimetre')->default(false);
            $table->boolean('corrige_manuellement')->default(false);
            $table->text('justification')->nullable();
            $table->timestamps();

            $table->index(['employe_id', 'horodatage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pointages');
    }
};
