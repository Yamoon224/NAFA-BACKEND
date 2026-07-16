<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RegleHoraire extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'nom',
        'heures_hebdo',
        'heure_debut',
        'heure_fin',
        'seuil_heures_sup',
    ];

    protected $casts = [
        'heures_hebdo' => 'decimal:2',
        'seuil_heures_sup' => 'decimal:2',
    ];

    public function plannings(): HasMany
    {
        return $this->hasMany(Planning::class);
    }
}
