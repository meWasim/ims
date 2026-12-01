<?php

use App\Modules\Central\RolePermission\Repositories\RolePermissionRepository;
use Spatie\Permission\Models\Role;

it('deletes legacy roles using a guard with no configured user provider', function () {
    $role = Role::query()->create([
        'name' => 'Legacy Sanctum Role',
        'guard_name' => 'sanctum',
    ]);

    expect(app(RolePermissionRepository::class)->delete($role->id))->toBeTrue()
        ->and(Role::query()->whereKey($role->id)->exists())->toBeFalse();
});
