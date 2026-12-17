<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('entity API returns all seeded entities', function () {
    $this->seed(DatabaseSeeder::class);
    $adminToken = User::query()
        ->where('role', 'ADMIN')
        ->firstOrFail()
        ->createToken('entity-api-test')
        ->plainTextToken;

    $response = $this->withToken($adminToken)->getJson('/api/entity');

    $response
        ->assertOk()
        ->assertJsonCount(12)
        ->assertJsonFragment([
            'id' => 'ent-001',
            'name' => 'Kantor Layanan Melati',
        ]);
});
