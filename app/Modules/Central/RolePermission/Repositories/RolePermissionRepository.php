<?php

namespace App\Modules\Central\RolePermission\Repositories;

use App\Modules\Central\RolePermission\Contracts\RolePermissionRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionRepository implements RolePermissionRepositoryInterface
{
    public function getRolesWithPermissions(): Collection
    {
        return Role::query()
            ->with('permissions')
            ->get();
    }

    public function getPermissions(): Collection
    {
        return Permission::query()
            ->get();
    }

    public function createRole(
        string $name
    ): Role {
        return Role::query()
            ->firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
    }

    public function find(
        int|string $id
    ): Role {
        return Role::query()
            ->with('permissions')
            ->findOrFail($id);
    }

    public function syncPermissions(
        int|string $roleId,
        array $permissionIds
    ): Role {
        $role = Role::query()
            ->findOrFail($roleId);

        $role->syncPermissions(
            array_map(
                fn ($permissionId) => (int) $permissionId,
                array_values($permissionIds)
            )
        );

        return $role->load('permissions');
    }

    public function delete(
        int|string $id
    ): bool {
        $role = $this->find($id);
        $userModel = getModelForGuard($role->guard_name);

        if (! is_string($userModel) || ! class_exists($userModel)) {
            $defaultGuard = config('auth.defaults.guard');
            $defaultUserModel = is_string($defaultGuard)
                ? getModelForGuard($defaultGuard)
                : null;

            if (! is_string($defaultUserModel) || ! class_exists($defaultUserModel)) {
                throw new RuntimeException(
                    "Cannot delete role [{$role->name}]: no user model is configured for guard [{$role->guard_name}] or the default guard."
                );
            }

            $role->guard_name = $defaultGuard;
        }

        return (bool) $role->delete();
    }
}
