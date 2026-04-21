<?php

use App\Models\User;

it('can list all users', function () {
    User::factory()->count(10)->create();

    $response = $this->getJson('/api/users');

    // $response->dump();

    $response->assertStatus(200)
        ->assertJsonCount(10, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => [
                    'id',
                    'name',
                    'email',
                    'created_at'
                ]
            ],
            'meta' => [
                'current_page',
                'from',
                'last_page',
                'links'
            ]
        ]);
});

it('can create users', function () {
    $admin = User::factory()->create();

    $response = $this->actingAs($admin)->postJson('/api/users', [
        'name' => 'JC',
        'email' => 'jc@example.com',
        'password' => 'secret',
        'password_confirmation' => 'secret',
    ]);

    // $response->dump();

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'message',
            'data'
        ]);
});

it('can update users', function () {
    $currentUser = User::factory()->create();
    $user = User::factory()->create();

    $response = $this->actingAs($currentUser)->putJson('/api/users/'. $user->id, [
        'name' => 'JC',
    ]);

    $response->dump();

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data'
        ]);
});

it('can delete users', function () {
    $currentUser = User::factory()->create();
    $user = User::factory()->create();

    $response = $this->actingAs($currentUser)->deleteJson('/api/users/'. $user->id);

    $response->dump();

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data'
        ]);
});