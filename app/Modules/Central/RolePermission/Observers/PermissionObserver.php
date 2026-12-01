<?php

namespace App\Modules\Central\RolePermission\Observers;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionObserver
{
    /**
     * Handle the Permission "created" event.
     */
    public function created(Permission $permission): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($permission);
        }
    }

    /**
     * Handle the Permission "updated" event.
     */
    public function updated(Permission $permission): void
    {
        // Optional: ensure admin still has updated permission
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole && !$adminRole->hasPermissionTo($permission->name)) {
            $adminRole->givePermissionTo($permission);
        }
    }

    /**
     * Handle the Permission "deleted" event.
     */
    public function deleted(Permission $permission): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            $adminRole->revokePermissionTo($permission);
        }
    }

    /**
     * Handle the Permission "restored" event.
     */
    public function restored(Permission $permission): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            $adminRole->givePermissionTo($permission);
        }
    }

    /**
     * Handle the Permission "force deleted" event.
     */
    public function forceDeleted(Permission $permission): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        if ($adminRole) {
            $adminRole->revokePermissionTo($permission);
        }
    }
}
