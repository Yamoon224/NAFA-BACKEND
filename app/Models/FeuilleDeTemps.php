<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeuilleDeTemps extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'feuilles_de_temps';

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'periode',
        'heures_travaillees',
        'heures_retard',
        'heures_supplementaires',
        'heures_absence',
        'statut',
        'valide_par_id',
        'valide_le',
    ];

    protected $casts = [
        'heures_travaillees' => 'decimal:2',
        'heures_retard' => 'decimal:2',
        'heures_supplementaires' => 'decimal:2',
        'heures_absence' => 'decimal:2',
        'valide_le' => 'datetime',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function validePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_id');
    }
}
