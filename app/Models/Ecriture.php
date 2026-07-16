<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ecriture extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'exercice_comptable_id',
        'journal_id',
        'numero_piece',
        'date_ecriture',
        'libelle',
        'source_type',
        'source_id',
        'cree_par_id',
    ];

    protected $casts = [
        'date_ecriture' => 'date',
    ];

    public function exerciceComptable(): BelongsTo
    {
        return $this->belongsTo(ExerciceComptable::class);
    }

    public function journal(): BelongsTo
    {
        return $this->belongsTo(Journal::class);
    }

    public function creePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cree_par_id');
    }

    public function lignes(): HasMany
    {
        return $this->hasMany(LigneEcriture::class);
    }

    public function totalDebit(): float
    {
        return (float) $this->lignes->sum('debit');
    }

    public function totalCredit(): float
    {
        return (float) $this->lignes->sum('credit');
    }
}
