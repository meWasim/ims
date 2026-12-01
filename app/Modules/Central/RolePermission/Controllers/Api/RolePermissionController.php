<?php

namespace App\Modules\Central\RolePermission\Controllers\Api;

use App\Modules\Central\RolePermission\Requests\StoreRolePermissionRequest;
use App\Modules\Central\RolePermission\Requests\UpdateRolePermissionRequest;
use App\Modules\Central\RolePermission\Services\RolePermissionService;
use Illuminate\Http\JsonResponse;

class RolePermissionController
{
    public function __construct(
        private readonly RolePermissionService $service
    ) {
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'roles' => $this->service->getRoles(),
            'permissions' => $this->service->getPermissions(),
        ]);
    }

    public function store(
        StoreRolePermissionRequest $request
    ): JsonResponse {
        $roleId = $request->validated('role_id');

        if (empty($roleId) && filled($request->validated('role_name', ''))) {
            $role = $this->service->createRole(
                $request->validated('role_name')
            );
            $roleId = $role->id;
        }

        $role = $this->service->save(
            $roleId,
            (array) $request->validated('permission_ids', [])
        );

        return response()->json([
            'message' => 'Role created and permissions assigned successfully.',
            'role' => $role,
        ], 201);
    }

    public function show(
        int|string $id
    ): JsonResponse {
        return response()->json(
            $this->service->getRole($id)
        );
    }

    public function update(
        UpdateRolePermissionRequest $request,
        int|string $id
    ): JsonResponse {
        $role = $this->service->save(
            $id,
            (array) $request->validated('permission_ids', [])
        );

        return response()->json([
            'message' => 'Permissions updated successfully.',
            'role' => $role,
        ]);
    }

    public function destroy(
        int|string $id
    ): JsonResponse {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Role deleted successfully.',
        ]);
    }
}
