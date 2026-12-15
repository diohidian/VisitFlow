<?php

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('entity API returns all seeded entities', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->getJson('/api/entity');

    $response
        ->assertOk()
        ->assertJsonCount(12)
        ->assertJsonFragment([
            'id' => 'ent-001',
            'name' => 'Kantor Layanan Melati',
        ]);
});
