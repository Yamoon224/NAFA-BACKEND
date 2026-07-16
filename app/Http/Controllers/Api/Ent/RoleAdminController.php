<?php

namespace App\Http\Controllers\Api\Ent;

use App\Http\Controllers\Controller;
use App\Models\Entreprise;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAdminController extends Controller
{
    public function __construct(private readonly PermissionRegistrar $permissionRegistrar)
    {
    }

    public function permissionsCatalogue(): JsonResponse
    {
        $this->authorize('viewAny', Entreprise::class);

        return response()->json(['data' => Permission::orderBy('name')->pluck('name')]);
    }

    public function index(Entreprise $entreprise): JsonResponse
    {
        $this->authorize('view', $entreprise);

        $roles = $this->avecContexteEntreprise($entreprise, fn () => Role::with('permissions')->orderBy('name')->get());

        return response()->json(['data' => $roles->map(fn (Role $role) => [
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions->pluck('name'),
        ])]);
    }

    public function update(Request $request, Entreprise $entreprise, Role $role): JsonResponse
    {
        $this->authorize('update', $entreprise);

        abort_unless($role->entreprise_id === $entreprise->id, 404);

        $data = $request->validate([
            'permissions' => ['required', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $this->avecContexteEntreprise($entreprise, function () use ($role, $data) {
            $role->syncPermissions($data['permissions']);
        });

        return response()->json(['data' => [
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->fresh()->permissions->pluck('name'),
        ]]);
    }

    private function avecContexteEntreprise(Entreprise $entreprise, callable $callback): mixed
    {
        $precedent = $this->permissionRegistrar->getPermissionsTeamId();
        $this->permissionRegistrar->setPermissionsTeamId($entreprise->id);

        try {
            return $callback();
        } finally {
            $this->permissionRegistrar->setPermissionsTeamId($precedent);
        }
    }
}
