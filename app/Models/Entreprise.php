<?php

namespace App\Models;

use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Entreprise extends Model
{
    use HasFactory, LogsTenantActivity;

    protected $fillable = [
        'raison_sociale',
        'identifiant_legal',
        'email',
        'telephone',
        'adresse',
        'devise',
        'langue',
        'fuseau_horaire',
        'statut',
        'modules_actifs',
        'limite_employes',
    ];

    protected $casts = [
        'modules_actifs' => 'array',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class);
    }

    public function sites(): HasMany
    {
        return $this->hasMany(Site::class);
    }

    public function departements(): HasMany
    {
        return $this->hasMany(Departement::class);
    }

    public function postes(): HasMany
    {
        return $this->hasMany(Poste::class);
    }
}
