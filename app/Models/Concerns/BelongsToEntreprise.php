<?php

namespace App\Models\Concerns;

use App\Models\Entreprise;
use App\Models\Scopes\EntrepriseScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToEntreprise
{
    protected static function bootBelongsToEntreprise(): void
    {
        static::addGlobalScope(new EntrepriseScope);

        static::creating(function (Model $model) {
            if (empty($model->entreprise_id) && auth()->check() && auth()->user()->entreprise_id !== null) {
                $model->entreprise_id = auth()->user()->entreprise_id;
            }
        });
    }

    public function entreprise(): BelongsTo
    {
        return $this->belongsTo(Entreprise::class);
    }
}
