<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun demo utama (sesuai README)
        User::updateOrCreate(
            ['email' => 'demo@visitflow.test'],
            [   'id' => '001', // ID tetap untuk demo
                'name'     => 'Demo Sales',
                'password' => Hash::make('password'),
            ]
        );

        // Sales tambahan (opsional, untuk multi-user)
        User::updateOrCreate(
            ['email' => 'sales2@visitflow.test'],
            [   'id' => '002', // ID tetap untuk demo
                'name'     => 'Sales Dua',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'dio@gmail.com'],
            [   'id' => '003', 
                'name'     => 'Dio',
                'role'     => 'ADMIN',
                'password' => Hash::make('password'),
            ]
        );
    }
}