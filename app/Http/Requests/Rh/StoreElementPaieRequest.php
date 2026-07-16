<?php

namespace App\Http\Requests\Rh;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreElementPaieRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', TenantExists::make('employes')],
            'type' => ['required', 'in:salaire_base,prime,retenue'],
            'libelle' => ['required', 'string', 'max:255'],
            'montant' => ['required', 'numeric'],
            'periode' => ['required', 'date_format:Y-m'],
        ];
    }
}
