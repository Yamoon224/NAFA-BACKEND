<?php

namespace App\Http\Requests\Fac;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreFactureRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'client_id' => ['required', TenantExists::make('clients')],
            'devis_id' => ['nullable', TenantExists::make('devis')],
            'type' => ['nullable', 'in:standard,proforma'],
            'date_facture' => ['nullable', 'date'],
            'date_echeance' => ['nullable', 'date'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['nullable', TenantExists::make('produits')],
            'lignes.*.libelle' => ['required', 'string', 'max:255'],
            'lignes.*.quantite' => ['required', 'numeric'],
            'lignes.*.prix_unitaire' => ['required', 'numeric', 'min:0'],
            'lignes.*.taux_tva' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
