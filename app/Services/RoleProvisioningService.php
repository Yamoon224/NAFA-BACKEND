<?php

namespace App\Services;

use App\Models\Entreprise;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleProvisioningService
{
    public function ensurePermissionCatalog(): void
    {
        $definitions = array_merge(...array_values(config('roles.standards')));

        foreach (array_unique($definitions) as $permission) {
            Permission::findOrCreate($permission, 'web');
        }
    }

    public function provisionStandardRoles(Entreprise $entreprise): void
    {
        $this->ensurePermissionCatalog();

        $this->withTeamContext($entreprise->id, function () {
            foreach (config('roles.standards') as $name => $permissions) {
                $role = Role::findOrCreate($name, 'web');
                $role->syncPermissions($permissions);
            }
        });
    }

    private function withTeamContext(?int $entrepriseId, callable $callback): mixed
    {
        $registrar = app(PermissionRegistrar::class);
        $previous = $registrar->getPermissionsTeamId();

        $registrar->setPermissionsTeamId($entrepriseId);

        try {
            return $callback();
        } finally {
            $registrar->setPermissionsTeamId($previous);
        }
    }
}
