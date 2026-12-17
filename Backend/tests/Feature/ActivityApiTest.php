<?php

use App\Models\Activity;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

function activityApiAdminToken(): string
{
    return User::query()
        ->where('role', 'ADMIN')
        ->firstOrFail()
        ->createToken('activity-api-test')
        ->plainTextToken;
}

test('activity API accepts an existing sales ID when creating a visit', function () {
    $this->seed(DatabaseSeeder::class);
    $salesId = User::query()
        ->where('email', 'demo@visitflow.test')
        ->value('id');

    $response = $this->withToken(activityApiAdminToken())->postJson('/api/activity', [
        'entity_id' => 'ent-001',
        'sales_id' => $salesId,
        'visit_date' => '2026-04-15',
        'segment' => 'B2G',
        'status' => 'NOT_VISITED',
    ]);

    $response->assertOk();
    expect(Activity::query()
        ->where('entity_id', 'ent-001')
        ->where('sales_id', $salesId)
        ->whereDate('visit_date', '2026-04-15')
        ->exists())->toBeTrue();
});

test('activity API rejects sales IDs that are not active sales users', function () {
    $this->seed(DatabaseSeeder::class);
    User::query()
        ->where('email', 'demo@visitflow.test')
        ->update(['role' => 'ADMIN']);
    $activityCount = Activity::query()->count();

    $response = $this->withToken(activityApiAdminToken())->postJson('/api/activity', [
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

    $response = $this->withToken(activityApiAdminToken())->putJson("/api/activity/{$activity->id}", [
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

    $response = $this->withToken(activityApiAdminToken())->putJson("/api/activity/{$activity->id}", []);

    $response->assertUnprocessable()->assertJsonValidationErrors('status');
});

test('activity API returns all activities', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->getJson('/api/activity');

    $response
        ->assertOk()
        ->assertJsonCount(9)
        ->assertJsonFragment([
            'entity_id' => 'ent-001',
            'status' => Activity::STATUS_NOT_VISITED,
        ]);
});

test('activity API rejects 422 when required fields are missing', function () {
    $this->seed(DatabaseSeeder::class);
    $response = $this->withToken(activityApiAdminToken())->postJson('/api/activity', []);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'entity_id',
            'sales_id',
            'visit_date',
            'segment',
            'status',
        ]);
});

test('activity API rejects 422 for an unknown entity', function () {
    $this->seed(DatabaseSeeder::class);
    $salesId = User::query()
        ->where('email', 'demo@visitflow.test')
        ->value('id');

    $response = $this->withToken(activityApiAdminToken())->postJson('/api/activity', [
        'entity_id' => 'ent-unknown',
        'sales_id' => $salesId,
        'visit_date' => '2026-05-01',
        'segment' => 'B2G',
        'status' => Activity::STATUS_NOT_VISITED,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors('entity_id');
});

test('activity API rejects 422 for invalid segment and status values', function () {
    $this->seed(DatabaseSeeder::class);
    $salesId = User::query()
        ->where('email', 'demo@visitflow.test')
        ->value('id');

    $response = $this->withToken(activityApiAdminToken())->postJson('/api/activity', [
        'entity_id' => 'ent-001',
        'sales_id' => $salesId,
        'visit_date' => '2026-05-02',
        'segment' => 'INVALID',
        'status' => 'INVALID',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['segment', 'status']);
});

test('activity API deletes an existing activity', function () {
    $this->seed(DatabaseSeeder::class);
    $activity = Activity::query()
        ->where('entity_id', 'ent-001')
        ->firstOrFail();

    $response = $this->withToken(activityApiAdminToken())->deleteJson("/api/activity/{$activity->id}");

    $response->assertOk()->assertJsonPath('id', $activity->id);
    $this->assertDatabaseMissing('activities', ['id' => $activity->id]);
});

test('activity API returns 404 for deleting an unknown activity', function () {
    $this->seed(DatabaseSeeder::class);

    $response = $this->withToken(activityApiAdminToken())->deleteJson(
        '/api/activity/ffffffff-ffff-4fff-8fff-ffffffffffff'
    );

    $response->assertNotFound();
});
