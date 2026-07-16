<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MessageTicket extends Model
{
    use HasFactory;

    protected $table = 'messages_ticket';

    protected $fillable = [
        'ticket_id',
        'auteur_id',
        'contenu',
        'interne',
    ];

    protected $casts = [
        'interne' => 'boolean',
    ];

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }
}
