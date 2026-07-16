<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Fournisseur extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'nom',
        'email',
        'telephone',
        'adresse',
        'identifiant_fiscal',
        'statut',
    ];

    public function commandes(): HasMany
    {
        return $this->hasMany(Commande::class);
    }
}
