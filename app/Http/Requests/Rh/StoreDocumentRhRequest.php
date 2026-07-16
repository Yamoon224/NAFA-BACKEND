<?php

namespace App\Http\Requests\Rh;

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
            'employe_id' => ['required', 'exists:employes,id'],
            'type' => ['required', 'string', 'max:100'],
            'titre' => ['required', 'string', 'max:255'],
            'fichier' => ['required', 'file', 'max:10240'],
        ];
    }
}
