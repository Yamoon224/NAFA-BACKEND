<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

/**
 * Règle `exists` scopée à l'entreprise de l'utilisateur connecté.
 *
 * La règle `exists:table,column` de Laravel interroge la table brute et
 * ignore les Global Scopes Eloquent (dont EntrepriseScope) : sans ce
 * wrapper, un utilisateur d'une entreprise pourrait référencer par ID une
 * ressource (employé, site, département…) appartenant à une autre
 * entreprise lors d'une création/modification.
 */
class TenantExists
{
    public static function make(string $table, string $column = 'id'): Exists
    {
        $entrepriseId = Auth::user()?->entreprise_id;

        $rule = Rule::exists($table, $column);

        if ($entrepriseId !== null) {
            $rule->where('entreprise_id', $entrepriseId);
        }

        return $rule;
    }
}
