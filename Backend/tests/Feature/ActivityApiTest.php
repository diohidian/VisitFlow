<?php

use App\Models\Activity;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('activity API accepts JSON requests without a CSRF token', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->postJson('/api/activity', [
        'entity_id' => 'ent-001',
        'sales_id' => '00000000-0000-0000-0000-000000000001',
        'visit_date' => '2026-04-15',
        'segment' => 'B2G',
        'status' => 'NOT_VISITED',
    ]);

    $response->assertOk();
    expect(Activity::query()
        ->where('entity_id', 'ent-001')
        ->where('sales_id', '00000000-0000-0000-0000-000000000001')
        ->whereDate('visit_date', '2026-04-15')
        ->exists())->toBeTrue();
});

test('activity API rejects sales IDs that are not active sales users', function () {
    $this->seed(DatabaseSeeder::class);
    User::query()
        ->where('email', 'demo@visitflow.test')
        ->update(['role' => 'ADMIN']);
    $activityCount = Activity::query()->count();

    $response = $this->postJson('/api/activity', [
        'entity_id' => 'ent-001',
        'sales_id' => 'ffffffff-ffff-4fff-8fff-ffffffffffff',
        'visit_date' => '2026-04-15',
        'segment' => 'B2G',
        'status' => 'NOT_VISITED',
    ]);

    $response->assertUnprocessable()->assertJsonValidationErrors('sales_id');
    expect(Activity::query()->count())->toBe($activityCount);
});

test('activity API updates the status for a valid activity ID', function () {
    $this->seed(DatabaseSeeder::class);
    $activity = Activity::query()
        ->where('entity_id', 'ent-001')
        ->firstOrFail();

    $response = $this->putJson("/api/activity/{$activity->id}", [
        'status' => Activity::STATUS_VISITED,
    ]);

    $response->assertOk()->assertJsonPath('status', Activity::STATUS_VISITED);
    $this->assertDatabaseHas('activities', [
        'id' => $activity->id,
        'status' => Activity::STATUS_VISITED,
    ]);
});

test('activity API names the status field when an update omits it', function () {
    $this->seed(DatabaseSeeder::class);
    $activity = Activity::query()->firstOrFail();

    $response = $this->putJson("/api/activity/{$activity->id}", []);

    $response->assertUnprocessable()->assertJsonValidationErrors('status');
});
