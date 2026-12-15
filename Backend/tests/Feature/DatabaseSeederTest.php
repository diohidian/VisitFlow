<?php

use App\Models\Activity;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('database seeding creates activities with generated IDs and sales names', function () {
    $this->seed(DatabaseSeeder::class);

    $activity = Activity::query()
        ->where('entity_id', 'ent-001')
        ->firstOrFail();

    $this->assertModelExists($activity);
    expect($activity->id)->not->toBeEmpty();
    expect($activity->sales_name)->toBe('Demo Sales');
});
