<?php

namespace App\Http\Requests\Ent;

use Illuminate\Foundation\Http\FormRequest;

class StoreEntrepriseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'raison_sociale' => ['required', 'string', 'max:255'],
            'identifiant_legal' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'adresse' => ['nullable', 'string'],
            'devise' => ['nullable', 'string', 'size:3'],
            'langue' => ['nullable', 'string', 'max:5'],
            'fuseau_horaire' => ['nullable', 'string', 'max:64'],
            'modules_actifs' => ['nullable', 'array'],
            'modules_actifs.*' => ['string'],
            'limite_employes' => ['nullable', 'integer', 'min:1'],
            'admin_nom' => ['required', 'string', 'max:255'],
            'admin_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'admin_password' => ['required', 'string', 'min:8'],
        ];
    }
}
