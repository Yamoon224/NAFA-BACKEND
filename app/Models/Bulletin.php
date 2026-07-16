<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bulletin extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'periode',
        'salaire_brut',
        'total_primes',
        'total_retenues',
        'salaire_net',
        'chemin_fichier',
        'genere_le',
    ];

    protected $casts = [
        'salaire_brut' => 'decimal:2',
        'total_primes' => 'decimal:2',
        'total_retenues' => 'decimal:2',
        'salaire_net' => 'decimal:2',
        'genere_le' => 'datetime',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}
