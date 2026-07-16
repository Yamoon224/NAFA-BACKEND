<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Planning extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'regle_horaire_id',
        'date_debut',
        'date_fin',
        'jours_travailles',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'jours_travailles' => 'array',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function regleHoraire(): BelongsTo
    {
        return $this->belongsTo(RegleHoraire::class);
    }
}
