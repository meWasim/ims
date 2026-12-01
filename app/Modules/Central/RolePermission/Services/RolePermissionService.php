<?php

namespace App\Modules\Central\RolePermission\Services;

use App\Modules\Central\RolePermission\Contracts\RolePermissionRepositoryInterface;
use Spatie\Permission\Models\Role;

class RolePermissionService
{
    public function __construct(
        protected RolePermissionRepositoryInterface $repository
    ) {
    }

    public function getRoles()
    {
        return $this->repository
            ->getRolesWithPermissions();
    }

    public function getPermissions()
    {
        return $this->repository
            ->getPermissions();
    }

    public function createRole(
        string $name
    ): Role {
        return $this->repository
            ->createRole(trim($name));
    }

    public function getRole(
        int|string $id
    ): Role {
        return $this->repository
            ->find($id);
    }

    public function save(
        int|string $roleId,
        array $permissionIds
    ): Role {
        return $this->repository
            ->syncPermissions(
                $roleId,
                array_values($permissionIds)
            );
    }

    public function delete(
        int|string $id
    ): bool {
        return $this->repository
            ->delete($id);
    }
}
