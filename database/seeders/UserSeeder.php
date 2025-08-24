<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'id' => 1,
            'name' => 'Admin SiDesa',
            'email' => 'admin@gmail.com',
            'password' => 'password',
            'status' => 'approved',
            'role_id' => '1', // Admin
        ]);
        User::create([
            'id' => 2,
            'name' => 'Penduduk 1',
            'email' => 'penduduk1@gmail.com',
            'password' => 'password',
            'status' => 'approved',
            'role_id' => '2', // Admin
        ]);
        Resident::create([
            'user_id' => 2,
            'nik' => '1234567890123456',
            'name' => 'Penduduk 1',
            'gender' => 'male',
            'birth_date' => '2008-07-25',
            'birth_place' => 'Pontianak',
            'address' => 'Jl. Raya No. 1',
            'marital_status' => 'single',
        ]);
    }
}
