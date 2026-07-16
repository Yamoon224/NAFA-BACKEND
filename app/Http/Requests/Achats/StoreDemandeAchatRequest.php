<?php

namespace App\Http\Requests\Achats;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreDemandeAchatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'motif' => ['nullable', 'string'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.article_id' => ['required', TenantExists::make('articles')],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.commentaire' => ['nullable', 'string', 'max:255'],
        ];
    }
}
