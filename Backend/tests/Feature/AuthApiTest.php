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
