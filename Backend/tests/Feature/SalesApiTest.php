<?php

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('sales API only returns active users with the sales role', function () {
    $this->seed(DatabaseSeeder::class);

    User::query()
        ->where('email', 'sales2@visitflow.test')
        ->update(['role' => 'ADMIN']);

    $inactiveSales = new User([
        'name' => 'Inactive Sales',
        'email' => 'inactive-sales@visitflow.test',
        'password' => 'password',
    ]);
    $inactiveSales->id = 'ffffffff-ffff-4fff-8fff-ffffffffffff';
    $inactiveSales->role = 'SALES';
    $inactiveSales->is_active = false;
    $inactiveSales->save();

    $adminToken = User::query()
        ->where('role', 'ADMIN')
        ->firstOrFail()
        ->createToken('sales-api-test')
        ->plainTextToken;

    $response = $this->withToken($adminToken)->getJson('/api/sales');

    $response->assertOk()->assertExactJson([
        [
            'id' => '01',
            'name' => 'Demo Sales',
        ],
    ]);
});
