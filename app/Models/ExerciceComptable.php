<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExerciceComptable extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'exercices_comptables';

    protected $fillable = [
        'entreprise_id',
        'libelle',
        'date_debut',
        'date_fin',
        'statut',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
    ];

    public function ecritures(): HasMany
    {
        return $this->hasMany(Ecriture::class);
    }

    public function estCloture(): bool
    {
        return $this->statut === 'cloture';
    }
}
