<?php

namespace App\Http\Requests\Achats;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreCommandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fournisseur_id' => ['required', TenantExists::make('fournisseurs')],
            'demande_achat_id' => ['nullable', TenantExists::make('demandes_achat')],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.article_id' => ['required', TenantExists::make('articles')],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.prix_unitaire' => ['required', 'numeric', 'min:0'],
        ];
    }
}
