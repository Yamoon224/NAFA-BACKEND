<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employe extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'user_id',
        'site_id',
        'departement_id',
        'poste_id',
        'manager_id',
        'matricule',
        'civilite',
        'nom',
        'prenom',
        'email',
        'telephone',
        'date_naissance',
        'adresse',
        'date_embauche',
        'statut',
        'solde_conge_jours',
        'personnes_a_contacter',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_embauche' => 'date',
        'solde_conge_jours' => 'decimal:2',
        'personnes_a_contacter' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function poste(): BelongsTo
    {
        return $this->belongsTo(Poste::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employe::class, 'manager_id');
    }

    public function subordonnes(): HasMany
    {
        return $this->hasMany(Employe::class, 'manager_id');
    }

    public function contrats(): HasMany
    {
        return $this->hasMany(Contrat::class);
    }

    public function contratActif(): HasMany
    {
        return $this->contrats()->where('statut', 'actif');
    }

    public function congesAbsences(): HasMany
    {
        return $this->hasMany(CongeAbsence::class);
    }

    public function documentsRh(): HasMany
    {
        return $this->hasMany(DocumentRh::class);
    }

    public function elementsPaie(): HasMany
    {
        return $this->hasMany(ElementPaie::class);
    }

    public function bulletins(): HasMany
    {
        return $this->hasMany(Bulletin::class);
    }

    public function pointages(): HasMany
    {
        return $this->hasMany(Pointage::class);
    }

    public function plannings(): HasMany
    {
        return $this->hasMany(Planning::class);
    }

    public function feuillesDeTemps(): HasMany
    {
        return $this->hasMany(FeuilleDeTemps::class);
    }

    public function nomComplet(): string
    {
        return trim("{$this->prenom} {$this->nom}");
    }
}
