<?php

namespace App\Http\Requests\Fac;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreDevisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', TenantExists::make('clients')],
            'date_devis' => ['nullable', 'date'],
            'date_validite' => ['nullable', 'date'],
            'remise_pourcent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['nullable', TenantExists::make('produits')],
            'lignes.*.libelle' => ['required', 'string', 'max:255'],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.prix_unitaire' => ['required', 'numeric', 'min:0'],
            'lignes.*.taux_tva' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
