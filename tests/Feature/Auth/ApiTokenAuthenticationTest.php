<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('issues a Sanctum token for valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'api@example.com',
        'password' => Hash::make('secret-password'),
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'api@example.com',
        'password' => 'secret-password',
        'device_name' => 'test-client',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonPath('user.id', $user->id)
        ->assertJsonStructure(['token', 'token_type', 'user']);

    expect($user->tokens()->where('name', 'test-client')->exists())->toBeTrue();
});

it('rejects invalid API credentials without issuing a token', function () {
    $user = User::factory()->create([
        'email' => 'api@example.com',
        'password' => Hash::make('secret-password'),
    ]);

    $this->postJson('/api/auth/login', [
        'email' => 'api@example.com',
        'password' => 'incorrect-password',
    ])
        ->assertUnauthorized()
        ->assertJson([
            'message' => 'The provided credentials are incorrect.',
        ]);

    expect($user->tokens()->count())->toBe(0);
});

it('requires a Sanctum token for user access and revokes that token on logout', function () {
    $user = User::factory()->create([
        'password' => Hash::make('secret-password'),
    ]);

    $token = $user->createToken('test-client')->plainTextToken;

    $this->getJson('/api/auth/user')
        ->assertUnauthorized();

    $this->withToken($token)
        ->getJson('/api/auth/user')
        ->assertOk()
        ->assertJsonPath('user.id', $user->id);

    $this->withToken($token)
        ->postJson('/api/auth/logout')
        ->assertOk();

    expect($user->fresh()->tokens()->count())->toBe(0);

    $this->withToken($token)
        ->getJson('/api/auth/user')
        ->assertUnauthorized();
});
