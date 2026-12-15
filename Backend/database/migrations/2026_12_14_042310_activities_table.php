
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            // UUID dibuat otomatis melalui Model Activity
            $table->uuid('id')->primary();

            // Relasi ke Entity
            $table->string('entity_id', 32);

            // Relasi ke User / Sales
            $table->uuid('sales_id');
            $table->string('sales_name');

            $table->enum('segment', ['B2G', 'B2B']);

            $table->date('visit_date');

            $table->enum('status', [
                'NOT_VISITED',
                'VISITED',
            ])->default('NOT_VISITED');

            $table->text('notes')->nullable();

            $table->timestamps();

            // Foreign Key Entity
            $table->foreign('entity_id')
                ->references('id')
                ->on('entities')
                ->restrictOnDelete();

            // Foreign Key User
            $table->foreign('sales_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            // Satu Entity hanya memiliki satu rencana per tanggal
            $table->unique(
                ['entity_id', 'visit_date'],
                'uq_activities_entity_date'
            );

            // Index untuk kebutuhan filtering
            $table->index('visit_date');
            $table->index('status');
            $table->index('segment');
            $table->index('sales_id');

            $table->index(
                ['segment', 'status', 'visit_date'],
                'idx_activities_filter'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
