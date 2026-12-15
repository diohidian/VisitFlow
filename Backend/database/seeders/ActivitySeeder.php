<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Entity;
use App\Models\User;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    public function run(): void
    {
        $demoUser = User::where('email', 'demo@visitflow.test')->firstOrFail();
        $sales2 = User::where('email', 'sales2@visitflow.test')->firstOrFail();

        // Index entitas berdasarkan nama+type untuk referensi gampang
        $ent = Entity::all()->keyBy(fn ($e) => "{$e->name}|{$e->type}");

        $activities = [
            // ===== Maret 2026 — untuk uji filter tanggal =====
            [
                'entity' => 'Kantor Layanan Melati|Instansi',
                'segment' => 'B2G',
                'visit_date' => '2026-03-01',   // batas bawah
                'status' => 'NOT_VISITED',
                'sales_id' => $demoUser->id,
            ],
            [
                'entity' => 'Dinas Pendidikan Melati|Instansi',
                'segment' => 'B2G',
                'visit_date' => '2026-03-15',
                'status' => 'VISITED',
                'sales_id' => $demoUser->id,
            ],
            [
                'entity' => 'Toko Sinar Jaya|Perusahaan',
                'segment' => 'B2B',
                'visit_date' => '2026-03-20',
                'status' => 'VISITED',
                'sales_id' => $demoUser->id,
            ],
            [
                'entity' => 'CV Melati Teknologi|Perusahaan',
                'segment' => 'B2B',
                'visit_date' => '2026-03-31',   // batas atas
                'status' => 'NOT_VISITED',
                'sales_id' => $sales2->id,
            ],

            // ===== Februari 2026 — di luar rentang Maret =====
            [
                'entity' => 'Balai Kota Anggrek|Instansi',
                'segment' => 'B2G',
                'visit_date' => '2026-02-25',
                'status' => 'VISITED',
                'sales_id' => $demoUser->id,
            ],

            // ===== April 2026 — di luar rentang Maret =====
            [
                'entity' => 'PT Sinar Abadi|Perusahaan',
                'segment' => 'B2B',
                'visit_date' => '2026-04-05',
                'status' => 'NOT_VISITED',
                'sales_id' => $sales2->id,
            ],

            // ===== Uji deduplikasi: dua "Melati Sejahtera" beda type =====
            [
                'entity' => 'Melati Sejahtera|Instansi',
                'segment' => 'B2G',
                'visit_date' => '2026-03-10',
                'status' => 'VISITED',
                'sales_id' => $demoUser->id,
            ],
            [
                'entity' => 'Melati Sejahtera|Perusahaan',
                'segment' => 'B2B',
                'visit_date' => '2026-03-12',
                'status' => 'NOT_VISITED',
                'sales_id' => $demoUser->id,
            ],

            // ===== Uji filter segment B2G + status VISITED =====
            [
                'entity' => 'Dinas Kesehatan Mawar|Instansi',
                'segment' => 'B2G',
                'visit_date' => '2026-03-18',
                'status' => 'VISITED',
                'sales_id' => $demoUser->id,
            ],
        ];

        foreach ($activities as $a) {
            $entity = $ent[$a['entity']] ?? null;

            if (! $entity) {
                continue; // skip kalau entitas belum ada
            }

            Activity::updateOrCreate(
                [
                    'entity_id' => $entity->id,
                    'visit_date' => $a['visit_date'],
                    'sales_id' => $a['sales_id'],
                ],
                [
                    'segment' => $a['segment'],
                    'status' => $a['status'],
                ]
            );
        }
    }
}
