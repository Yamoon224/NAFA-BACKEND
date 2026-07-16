<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MouvementStock extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'mouvements_stock';

    protected $fillable = [
        'entreprise_id',
        'article_id',
        'type',
        'quantite',
        'motif',
        'reference_type',
        'reference_id',
    ];

    protected $casts = [
        'quantite' => 'decimal:2',
    ];

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
