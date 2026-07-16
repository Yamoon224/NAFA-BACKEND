<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Taxe extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'nom',
        'taux',
        'compte_comptable_id',
    ];

    protected $casts = [
        'taux' => 'decimal:2',
    ];

    public function compteComptable(): BelongsTo
    {
        return $this->belongsTo(CompteComptable::class);
    }
}
