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
    $inactiveSales->id = '00000000-0000-0000-0000-000000000003';
    $inactiveSales->role = 'SALES';
    $inactiveSales->is_active = false;
    $inactiveSales->save();

    $response = $this->getJson('/api/sales');

    $response->assertOk()->assertExactJson([
        [
            'id' => '00000000-0000-0000-0000-000000000001',
            'name' => 'Demo Sales',
        ],
    ]);
});
