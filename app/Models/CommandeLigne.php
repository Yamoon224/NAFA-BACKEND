<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommandeLigne extends Model
{
    use HasFactory;

    protected $table = 'commande_lignes';

    protected $fillable = [
        'commande_id',
        'article_id',
        'quantite',
        'prix_unitaire',
        'quantite_recue',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
        'prix_unitaire' => 'decimal:2',
        'quantite_recue' => 'decimal:2',
    ];

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function quantiteRestante(): float
    {
        return (float) $this->quantite - (float) $this->quantite_recue;
    }
}
