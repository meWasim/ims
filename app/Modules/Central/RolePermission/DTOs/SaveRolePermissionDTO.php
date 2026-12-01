<?php

namespace App\Modules\Central\RolePermission\DTOs;

final readonly class SaveRolePermissionDTO
{
    public function __construct(
        public int|string $roleId,
        public array $permissionIds,
    ) {
    }

    public static function fromArray(
        array $data
    ): self {
        return new self(
            $data['role_id'] ?? $data['roleId'] ?? 0,
            array_values((array) ($data['permission_ids'] ?? [])),
        );
    }

    public function toArray(): array
    {
        return [
            'role_id' => $this->roleId,
            'permission_ids' => $this->permissionIds,
        ];
    }
}

