<?php

namespace App\Http\Requests\Sup;

use App\Support\TenantExists;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categorie_id' => ['nullable', TenantExists::make('categories_ticket')],
            'sujet' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'priorite' => ['nullable', 'in:basse,normale,haute,urgente'],
        ];
    }
}
