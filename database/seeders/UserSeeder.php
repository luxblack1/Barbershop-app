<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Andi Pratama',
            'phone' => '08123456789',
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'phone' => '08234567890',
        ]);

        User::create([
            'name' => 'Eko Susanto',
            'phone' => '08345678901',
        ]);

        User::create([
            'name' => 'Dewi Lestari',
            'phone' => '08456789012',
        ]);

        User::create([
            'name' => 'Fajar Hidayat',
            'phone' => '08567890123',
        ]);
    }
}
