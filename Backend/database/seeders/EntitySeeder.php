<?php

namespace Database\Seeders;

use App\Models\Entity;
use Illuminate\Database\Seeder;

class EntitySeeder extends Seeder
{
    public function run(): void
    {
        $entities = [
            // ===== B2G =====
            ['id' => 'ent-001', 'name' => 'Kantor Layanan Melati',      'type' => 'Instansi',   'segment' => 'B2G', 'region' => 'Bandung'],
            ['id' => 'ent-002', 'name' => 'Dinas Pendidikan Melati',    'type' => 'Instansi',   'segment' => 'B2G', 'region' => 'Bandung'],
            ['id' => 'ent-003', 'name' => 'Kantor Kecamatan Melati',    'type' => 'Instansi',   'segment' => 'B2G', 'region' => 'Bogor'],
            ['id' => 'ent-004', 'name' => 'Balai Kota Anggrek',         'type' => 'Instansi',   'segment' => 'B2G', 'region' => 'Jakarta'],
            ['id' => 'ent-005', 'name' => 'Dinas Kesehatan Mawar',      'type' => 'Instansi',   'segment' => 'B2G', 'region' => 'Surabaya'],

            // ===== B2B =====
            ['id' => 'ent-006', 'name' => 'Toko Sinar Jaya',            'type' => 'Perusahaan', 'segment' => 'B2B', 'region' => 'Jakarta'],
            ['id' => 'ent-007', 'name' => 'PT Sinar Abadi',             'type' => 'Perusahaan', 'segment' => 'B2B', 'region' => 'Surabaya'],
            ['id' => 'ent-008', 'name' => 'CV Melati Teknologi',        'type' => 'Perusahaan', 'segment' => 'B2B', 'region' => 'Bandung'],
            ['id' => 'ent-009', 'name' => 'PT Melati Digital',          'type' => 'Perusahaan', 'segment' => 'B2B', 'region' => 'Jakarta'],
            ['id' => 'ent-010', 'name' => 'UD Sinar Makmur',            'type' => 'Perusahaan', 'segment' => 'B2B', 'region' => 'Medan'],

            // ===== Edge-case: nama mirip untuk uji deduplikasi =====
            // Sama-sama "Melati" tapi type beda → harus muncul dua-duanya
            ['id' => 'ent-011', 'name' => 'Melati Sejahtera',           'type' => 'Instansi',   'segment' => 'B2G', 'region' => 'Bandung'],
            ['id' => 'ent-012', 'name' => 'Melati Sejahtera',           'type' => 'Perusahaan', 'segment' => 'B2B', 'region' => 'Bandung'],
        ];

        foreach ($entities as $e) {
            Entity::updateOrCreate(
                ['name' => $e['name'], 'type' => $e['type']],   // kunci dedup
                $e
            );
        }
    }
}
