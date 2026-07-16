<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CompteComptable extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'comptes_comptables';

    protected $fillable = [
        'entreprise_id',
        'compte_parent_id',
        'numero',
        'libelle',
        'type',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(CompteComptable::class, 'compte_parent_id');
    }

    public function lignesEcriture(): HasMany
    {
        return $this->hasMany(LigneEcriture::class);
    }
}
