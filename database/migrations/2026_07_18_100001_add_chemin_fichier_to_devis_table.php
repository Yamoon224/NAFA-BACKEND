<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->string('chemin_fichier')->nullable()->after('remise_pourcent');
            $table->timestamp('genere_le')->nullable()->after('chemin_fichier');
        });
    }

    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->dropColumn(['chemin_fichier', 'genere_le']);
        });
    }
};
