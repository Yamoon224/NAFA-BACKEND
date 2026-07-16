<?php

namespace App\Http\Requests\Rh;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRhRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', TenantExists::make('employes')],
            'type' => ['required', 'string', 'max:100'],
            'titre' => ['required', 'string', 'max:255'],
            'fichier' => ['required', 'file', 'max:10240'],
        ];
    }
}
