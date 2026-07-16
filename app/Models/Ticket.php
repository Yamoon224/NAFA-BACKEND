<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'categorie_id',
        'demandeur_id',
        'assigne_a_id',
        'reference',
        'sujet',
        'description',
        'priorite',
        'statut',
        'origine',
        'ouvert_le',
        'premiere_prise_en_charge_le',
        'mis_en_attente_le',
        'escalade_le',
        'temps_attente_minutes',
        'resolu_le',
        'cloture_le',
        'satisfaction_note',
    ];

    protected $casts = [
        'ouvert_le' => 'datetime',
        'premiere_prise_en_charge_le' => 'datetime',
        'mis_en_attente_le' => 'datetime',
        'escalade_le' => 'datetime',
        'resolu_le' => 'datetime',
        'cloture_le' => 'datetime',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieTicket::class, 'categorie_id');
    }

    public function demandeur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function assigneA(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigne_a_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(MessageTicket::class);
    }

    public function estEnRetard(): bool
    {
        if (in_array($this->statut, ['resolu', 'cloture'], true)) {
            return false;
        }

        $delai = $this->categorie?->delai_resolution_minutes;

        if ($delai === null) {
            return false;
        }

        $minutesEcoulees = $this->ouvert_le->diffInMinutes(now()) - $this->temps_attente_minutes;

        return $minutesEcoulees > $delai;
    }

    /**
     * Un ticket non pris en charge (statut encore « nouveau ») au-delà du
     * délai de prise en charge de sa catégorie doit être escaladé (§5.8).
     */
    public function estEnRetardPriseEnCharge(): bool
    {
        if ($this->statut !== 'nouveau' || $this->escalade_le !== null) {
            return false;
        }

        $delai = $this->categorie?->delai_prise_en_charge_minutes;

        if ($delai === null) {
            return false;
        }

        return $this->ouvert_le->diffInMinutes(now()) > $delai;
    }
}
