<?php

namespace App\Modules\Central\RolePermission\Controllers\Web;

use App\Modules\Central\RolePermission\Requests\StoreRolePermissionRequest;
use App\Modules\Central\RolePermission\Requests\UpdateRolePermissionRequest;
use App\Modules\Central\RolePermission\Services\RolePermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RolePermissionController
{
    public function __construct(
        private readonly RolePermissionService $service
    ) {
    }

    public function index(): View
    {
        return view(
            'role-permissions::index',
            [
                'roles' => $this->service->getRoles(),
                'permissions' => $this->service->getPermissions(),
            ]
        );
    }

    public function create(): RedirectResponse
    {
        return redirect()->route(
            'role-permissions.index'
        );
    }

    public function store(
        StoreRolePermissionRequest $request
    ): RedirectResponse {
        $this->service->save(
            $request->validated('role_id'),
            (array) $request->validated('permission_ids', [])
        );

        return redirect()->route(
            'role-permissions.index'
        );
    }

    public function show(
        int|string $id
    ): RedirectResponse {
        return redirect()->route(
            'role-permissions.index'
        );
    }

    public function edit(
        int|string $id
    ): RedirectResponse {
        return redirect()->route(
            'role-permissions.index'
        );
    }

    public function update(
        UpdateRolePermissionRequest $request,
        int|string $id
    ): RedirectResponse {
        $this->service->save(
            $id,
            (array) $request->validated('permission_ids', [])
        );

        return redirect()->route(
            'role-permissions.index'
        );
    }

    public function destroy(
        int|string $id
    ): RedirectResponse {
        $this->service->delete($id);

        return redirect()->route(
            'role-permissions.index'
        );
    }
}
