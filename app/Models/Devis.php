<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Devis extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $table = 'devis';

    protected $fillable = [
        'entreprise_id',
        'client_id',
        'numero',
        'statut',
        'date_devis',
        'date_validite',
        'remise_pourcent',
    ];

    protected $casts = [
        'date_devis' => 'date',
        'date_validite' => 'date',
        'remise_pourcent' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(DevisLigne::class);
    }

    public function montantHt(): float
    {
        $brut = (float) $this->lignes->sum(fn (DevisLigne $l) => $l->quantite * $l->prix_unitaire);

        return round($brut * (1 - $this->remise_pourcent / 100), 2);
    }
}
