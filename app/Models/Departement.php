<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $fillable = [
        'entreprise_id',
        'site_id',
        'departement_parent_id',
        'nom',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Departement::class, 'departement_parent_id');
    }

    public function enfants(): HasMany
    {
        return $this->hasMany(Departement::class, 'departement_parent_id');
    }

    public function postes(): HasMany
    {
        return $this->hasMany(Poste::class);
    }

    public function employes(): HasMany
    {
        return $this->hasMany(Employe::class);
    }
}
