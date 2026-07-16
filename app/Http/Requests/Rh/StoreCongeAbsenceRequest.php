<?php

namespace App\Http\Requests\Rh;

use Illuminate\Foundation\Http\FormRequest;

class StoreCongeAbsenceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employe_id' => ['required', 'exists:employes,id'],
            'type' => ['required', 'in:conge_paye,maladie,sans_solde,autre'],
            'date_debut' => ['required', 'date'],
            'date_fin' => ['required', 'date', 'after_or_equal:date_debut'],
            'nombre_jours' => ['required', 'numeric', 'min:0.5'],
            'motif' => ['nullable', 'string'],
        ];
    }
}
