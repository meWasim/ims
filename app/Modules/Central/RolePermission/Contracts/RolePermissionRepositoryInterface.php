<?php

namespace App\Modules\Central\RolePermission\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Spatie\Permission\Models\Role;

interface RolePermissionRepositoryInterface
{
    public function getRolesWithPermissions(): Collection;

    public function getPermissions(): Collection;

    public function createRole(
        string $name
    ): Role;

    public function find(
        int|string $id
    ): Role;

    public function syncPermissions(
        int|string $roleId,
        array $permissionIds
    ): Role;

    public function delete(
        int|string $id
    ): bool;
}

