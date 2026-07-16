<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ElementPaie extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'type',
        'libelle',
        'montant',
        'periode',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}
