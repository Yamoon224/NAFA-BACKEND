<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reception extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'commande_id',
        'date_reception',
        'statut',
        'recu_par_id',
    ];

    protected $casts = [
        'date_reception' => 'date',
    ];

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    public function recuPar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recu_par_id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(ReceptionLigne::class);
    }
}
