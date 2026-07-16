<?php

namespace App\Http\Requests\Ent;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEntrepriseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'raison_sociale' => ['sometimes', 'required', 'string', 'max:255'],
            'identifiant_legal' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'devise' => ['sometimes', 'string', 'size:3'],
            'langue' => ['sometimes', 'string', 'max:5'],
            'fuseau_horaire' => ['sometimes', 'string', 'max:64'],
            'modules_actifs' => ['nullable', 'array'],
            'modules_actifs.*' => ['string'],
            'limite_employes' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
