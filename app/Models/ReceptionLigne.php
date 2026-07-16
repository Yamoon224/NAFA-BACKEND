<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceptionLigne extends Model
{
    use HasFactory;

    protected $table = 'reception_lignes';

    protected $fillable = [
        'reception_id',
        'commande_ligne_id',
        'quantite_recue',
        'conforme',
    ];

    protected $casts = [
        'quantite_recue' => 'decimal:2',
        'conforme' => 'boolean',
    ];

    public function reception(): BelongsTo
    {
        return $this->belongsTo(Reception::class);
    }

    public function commandeLigne(): BelongsTo
    {
        return $this->belongsTo(CommandeLigne::class);
    }
}
