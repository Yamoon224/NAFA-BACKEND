<?php

namespace App\Http\Requests\Rh;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreContratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', TenantExists::make('employes')],
            'type' => ['required', 'in:cdi,cdd,stage,interim,autre'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'salaire_base' => ['required', 'numeric', 'min:0'],
            'periode_essai_fin' => ['nullable', 'date'],
            'statut' => ['nullable', 'in:actif,termine,resilie'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
