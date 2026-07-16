<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentRh extends Model
{
    use BelongsToEntreprise, HasFactory;

    protected $table = 'document_rhs';

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'type',
        'titre',
        'chemin_fichier',
        'genere_le',
    ];

    protected $casts = [
        'genere_le' => 'datetime',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }
}
