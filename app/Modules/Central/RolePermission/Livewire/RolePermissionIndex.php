<?php

namespace App\Modules\Central\RolePermission\Livewire;

use Livewire\Component;

use App\Modules\Central\RolePermission\Services\RolePermissionService;

class RolePermissionIndex extends Component
{
    public string $role_id = '';

    public string $role_name = '';

    public array $permission_ids = [];

    public bool $showModal = false;

    public ?int $editingRoleId = null;

    public function create(): void
    {
        $this->resetForm();

        $this->showModal = true;
    }

    public function edit(
        int|string $id,
        RolePermissionService $service
    ): void {
        $role = $service->getRole($id);

        $this->editingRoleId = $role->id;

        $this->role_id = (string) $role->id;

        $this->role_name = $role->name;

        $this->permission_ids = $role->permissions
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->toArray();

        $this->showModal = true;
    }

    public function save(
        RolePermissionService $service
    ): void {
        $this->validate([
            'role_name' => [
                'nullable',
                'string',
                'max:255',
                'unique:roles,name,' . ($this->editingRoleId ?? 'NULL'),
            ],
            'role_id' => [
                'nullable',
                'integer',
                'exists:roles,id',
            ],

            'permission_ids' => [
                'required',
                'array',
                'min:1',
            ],

            'permission_ids.*' => [
                'integer',
                'exists:permissions,id',
            ],
        ]);

        if (
            empty($this->role_id)
            && filled($this->role_name)
        ) {
            $role = $service->createRole($this->role_name);
            $this->role_id = (string) $role->id;
        }

        if (empty($this->role_id)) {
            $this->addError(
                'role_id',
                'Please choose an existing role or enter a new role name.'
            );

            return;
        }

        $service->save(
            $this->role_id,
            $this->permission_ids
        );

        $this->resetForm();

        session()->flash(
            'success',
            'Role created and permissions assigned successfully.'
        );
    }

    public function delete(
        int|string $id,
        RolePermissionService $service
    ): void {
        $service->delete($id);

        session()->flash(
            'success',
            'Role deleted successfully.'
        );
    }

    private function resetForm(): void
    {
        $this->reset([
            'role_id',
            'role_name',
            'permission_ids',
            'editingRoleId',
            'showModal',
        ]);
    }

    public function render(
        RolePermissionService $service
    ) {
        return view(
            'role-permissions::index',
            [
                'roles' => $service->getRoles(),
                'permissions' => $service->getPermissions(),
            ]
        );
    }
}
