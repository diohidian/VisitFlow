<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

test('login API returns a token for valid admin credentials', function () {
    $admin = new User([
        'name' => 'Admin VisitFlow',
        'email' => 'admin@visitflow.test',
        'password' => 'password',
    ]);
    $admin->id = '1111';
    $admin->role = 'ADMIN';
    $admin->is_active = true;
    $admin->save();

    $response = $this->postJson('/api/login', [
        'email' => 'admin@visitflow.test',
        'password' => 'password',
    ]);

    $response
        ->assertOk()
        ->assertJsonStructure([
            'token',
            'user' => ['id', 'name', 'email'],
        ])
        ->assertJsonPath('user.email', 'admin@visitflow.test');
});

test('login API rejects 422 for invalid credentials', function () {
    $admin = new User([
        'name' => 'Admin VisitFlow',
        'email' => 'admin@visitflow.test',
        'password' => 'password',
    ]);
    $admin->id = '1111';
    $admin->role = 'ADMIN';
    $admin->is_active = true;
    $admin->save();

    $response = $this->postJson('/api/login', [
        'email' => 'admin@visitflow.test',
        'password' => 'wrong-password',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('login API rejects 422 for users that are not admins', function () {
    $sales = new User([
        'name' => 'Sales VisitFlow',
        'email' => 'sales@visitflow.test',
        'password' => Hash::make('password'),
    ]);
    $sales->id = '222';
    $sales->role = 'SALES';
    $sales->is_active = true;
    $sales->save();

    $response = $this->postJson('/api/login', [
        'email' => 'sales@visitflow.test',
        'password' => 'password',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

test('login API rejects 422 for missing email and password', function () {
    $response = $this->postJson('/api/login', []);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email', 'password']);
});

test('dashboard data remains accessible without authentication', function () {
    $this->getJson('/api/dashboard')
        ->assertOk()
        ->assertJsonStructure(['activities', 'entities', 'sales']);

    $this->getJson('/api/activity')->assertOk();
});

test('sales, entity, and visit changes require authentication', function () {
    $admin = new User([
        'name' => 'Admin VisitFlow',
        'email' => 'admin@visitflow.test',
        'password' => 'password',
    ]);
    $admin->id = '3333';
    $admin->role = 'ADMIN';
    $admin->is_active = true;
    $admin->save();

    $this->postJson('/api/activity')->assertUnauthorized();
    $this->putJson('/api/activity/not-a-real-activity', ['status' => 'VISITED'])->assertUnauthorized();
    $this->deleteJson('/api/activity/not-a-real-activity')->assertUnauthorized();
    $this->getJson('/api/entity')->assertUnauthorized();
    $this->getJson('/api/sales')->assertUnauthorized();

    $token = $admin->createToken('test-token')->plainTextToken;

    $this->withToken($token)->getJson('/api/entity')->assertOk();
    $this->withToken($token)->getJson('/api/sales')->assertOk();

    $this->withToken($token)
        ->getJson('/api/me')
        ->assertOk()
        ->assertJsonPath('email', 'admin@visitflow.test');

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertOk();

    $this->assertDatabaseCount('personal_access_tokens', 0);
});
