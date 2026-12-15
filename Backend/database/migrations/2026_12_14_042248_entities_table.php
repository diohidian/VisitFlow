<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('entities', function (Blueprint $table) {
            $table->string('id', 32)->primary();          // ent-001, ent-002, ...
            $table->string('name', 160);
            $table->string('type', 80);                   // Instansi, Perusahaan, dll
            $table->enum('segment', ['B2G', 'B2B']);
            $table->string('region', 80);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Cegah duplikat: nama + tipe + segmen + wilayah
            $table->unique(['name', 'type', 'segment', 'region'], 'uq_entities_identity');

            $table->index('segment');
            $table->index('region');
            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('entities');
    }
};
