<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompteBancaire extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'comptes_bancaires';

    protected $fillable = [
        'entreprise_id',
        'nom',
        'banque',
        'iban',
        'solde_initial',
    ];

    protected $casts = [
        'solde_initial' => 'decimal:2',
    ];
}
