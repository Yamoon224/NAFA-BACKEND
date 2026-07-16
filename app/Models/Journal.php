<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Journal extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'journaux';

    protected $fillable = [
        'entreprise_id',
        'code',
        'libelle',
        'type',
    ];

    public function ecritures(): HasMany
    {
        return $this->hasMany(Ecriture::class);
    }
}
