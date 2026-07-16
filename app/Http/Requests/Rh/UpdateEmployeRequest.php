<?php

namespace App\Http\Requests\Rh;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEmployeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['nullable', 'exists:users,id'],
            'site_id' => ['nullable', 'exists:sites,id'],
            'departement_id' => ['nullable', 'exists:departements,id'],
            'poste_id' => ['nullable', 'exists:postes,id'],
            'manager_id' => ['nullable', 'exists:employes,id'],
            'matricule' => ['sometimes', 'required', 'string', 'max:50'],
            'civilite' => ['nullable', 'string', 'max:20'],
            'nom' => ['sometimes', 'required', 'string', 'max:255'],
            'prenom' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:50'],
            'date_naissance' => ['nullable', 'date'],
            'adresse' => ['nullable', 'string'],
            'date_embauche' => ['nullable', 'date'],
            'statut' => ['nullable', 'in:actif,suspendu,sorti'],
            'solde_conge_jours' => ['nullable', 'numeric', 'min:0'],
            'personnes_a_contacter' => ['nullable', 'array'],
        ];
    }
}
