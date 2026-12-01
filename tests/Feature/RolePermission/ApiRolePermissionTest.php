<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;

it('creates an API role with the shared web guard and assigns web permissions', function () {
    $user = User::factory()->create();
    $permission = Permission::query()->create([
        'name' => 'reports.view',
        'guard_name' => 'web',
    ]);
    $token = $user->createToken('test-client')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/role-permissions', [
        'role_name' => 'Teacher',
        'permission_ids' => [$permission->id],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('role.name', 'Teacher')
        ->assertJsonPath('role.guard_name', 'web')
        ->assertJsonPath('role.permissions.0.id', $permission->id);
});
