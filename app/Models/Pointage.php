<?php

namespace App\Models;

use App\Models\Concerns\BelongsToEntreprise;
use App\Models\Concerns\LogsTenantActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pointage extends Model
{
    use BelongsToEntreprise, HasFactory, LogsTenantActivity;

    protected $fillable = [
        'entreprise_id',
        'employe_id',
        'site_id',
        'type',
        'horodatage',
        'source',
        'latitude',
        'longitude',
        'hors_perimetre',
        'corrige_manuellement',
        'justification',
    ];

    protected $casts = [
        'horodatage' => 'datetime',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'hors_perimetre' => 'boolean',
        'corrige_manuellement' => 'boolean',
    ];

    public function employe(): BelongsTo
    {
        return $this->belongsTo(Employe::class);
    }

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
