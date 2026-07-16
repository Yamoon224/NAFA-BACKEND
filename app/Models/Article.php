<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Article extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'reference',
        'nom',
        'description',
        'unite',
        'prix_achat',
        'stock_actuel',
        'seuil_reapprovisionnement',
    ];

    protected $casts = [
        'prix_achat' => 'decimal:2',
        'stock_actuel' => 'decimal:2',
        'seuil_reapprovisionnement' => 'decimal:2',
    ];

    public function mouvementsStock(): HasMany
    {
        return $this->hasMany(MouvementStock::class);
    }

    public function sousLeSeuil(): bool
    {
        return $this->seuil_reapprovisionnement !== null && $this->stock_actuel < $this->seuil_reapprovisionnement;
    }
}
