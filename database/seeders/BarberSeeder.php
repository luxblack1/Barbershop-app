<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barber;

class BarberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barber::create([
            'barber_name' => 'Ahmad Wijaya',
            'skill_level' => 'Senior',
        ]);

        Barber::create([
            'barber_name' => 'Budi Santoso',
            'skill_level' => 'Junior',
        ]);

        Barber::create([
            'barber_name' => 'Rizki Firmansyah',
            'skill_level' => 'Master',
        ]);
    }
}
