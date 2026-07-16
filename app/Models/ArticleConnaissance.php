<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleConnaissance extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'articles_connaissance';

    protected $fillable = [
        'entreprise_id',
        'categorie_id',
        'titre',
        'contenu',
    ];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieTicket::class, 'categorie_id');
    }
}
