<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CongeAbsence extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'type',
        'date_debut',
        'date_fin',
        'nombre_jours',
        'motif',
        'statut',
        'valide_par_manager_id',
        'valide_par_manager_at',
        'valide_par_rh_id',
        'valide_par_rh_at',
        'motif_refus',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin' => 'date',
        'nombre_jours' => 'decimal:2',
        'valide_par_manager_at' => 'datetime',
        'valide_par_rh_at' => 'datetime',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function valideParManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_manager_id');
    }

    public function valideParRh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_rh_id');
    }
}
