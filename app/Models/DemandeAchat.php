<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DemandeAchat extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $table = 'demandes_achat';

    protected $fillable = [
        'entreprise_id',
        'demandeur_id',
        'statut',
        'motif',
        'valide_par_id',
        'valide_le',
        'motif_refus',
    ];

    protected $casts = [
        'valide_le' => 'datetime',
    ];

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function valideParUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'valide_par_id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(DemandeAchatLigne::class);
    }

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }
}
