<?php

namespace App\Http\Requests\Rh;

use App\Support\TenantExists;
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
            'user_id' => ['nullable', TenantExists::make('users')],
            'site_id' => ['nullable', TenantExists::make('sites')],
            'departement_id' => ['nullable', TenantExists::make('departements')],
            'poste_id' => ['nullable', TenantExists::make('postes')],
            'manager_id' => ['nullable', TenantExists::make('employes')],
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
