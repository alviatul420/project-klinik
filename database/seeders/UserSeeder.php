<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'doctor',
            'email' => 'dokter3@gmail.com',
            'role' => 'dokter',
            'password' => Hash::make('doctorId'),
        ]);

        User::create([
            'name' => 'Resepsionis',
            'email' => 'resepsionis@gmail.com',
            'role' => 'resepsionis',   // ← INI YANG BENAR
            'password' => Hash::make('resepsionis'),
        ]);
    }
}
