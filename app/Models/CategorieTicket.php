<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorieTicket extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'categories_ticket';

    protected $fillable = [
        'entreprise_id',
        'nom',
        'delai_prise_en_charge_minutes',
        'delai_resolution_minutes',
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'categorie_id');
    }
}
