<?php

namespace App\Http\Requests\Presence;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StorePlanningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', TenantExists::make('employes')],
            'regle_horaire_id' => ['nullable', TenantExists::make('regle_horaires')],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'jours_travailles' => ['nullable', 'array'],
            'jours_travailles.*' => ['string', 'in:lun,mar,mer,jeu,ven,sam,dim'],
        ];
    }
}
