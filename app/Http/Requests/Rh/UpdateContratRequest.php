<?php

namespace App\Http\Requests\Rh;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContratRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['sometimes', 'required', 'in:cdi,cdd,stage,interim,autre'],
            'date_debut' => ['sometimes', 'required', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
            'salaire_base' => ['sometimes', 'required', 'numeric', 'min:0'],
            'periode_essai_fin' => ['nullable', 'date'],
            'statut' => ['nullable', 'in:actif,termine,resilie'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
