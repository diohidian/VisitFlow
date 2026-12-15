<?php

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

test('activity copies the sales user name when assigned', function () {
    Schema::create('users', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->timestamps();
    });

    Schema::create('activities', function (Blueprint $table): void {
        $table->uuid('id')->primary();
        $table->string('entity_id', 32);
        $table->uuid('sales_id');
        $table->string('sales_name');
        $table->date('visit_date');
        $table->string('segment');
        $table->string('status');
        $table->text('notes')->nullable();
        $table->timestamps();
    });

    $firstSales = new User([
        'name' => 'Sales One',
        'email' => 'sales-one@example.test',
        'password' => 'password',
    ]);
    $firstSales->id = '11111111-1111-4111-8111-111111111111';
    $firstSales->save();

    $secondSales = new User([
        'name' => 'Sales Two',
        'email' => 'sales-two@example.test',
        'password' => 'password',
    ]);
    $secondSales->id = '22222222-2222-4222-8222-222222222222';
    $secondSales->save();

    $activity = $firstSales->activities()->create([
        'entity_id' => 'ent-001',
        'visit_date' => '2026-12-14',
        'segment' => 'B2G',
        'status' => Activity::STATUS_NOT_VISITED,
    ]);

    expect($activity->sales_name)->toBe('Sales One');

    $activity->sales_id = $secondSales->id;
    $activity->save();

    expect($activity->sales_name)->toBe('Sales Two');
    $this->assertDatabaseHas('activities', [
        'id' => $activity->id,
        'sales_name' => 'Sales Two',
    ]);
});
