<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Budi Karyawan',
            'no_karyawan' => 'K001',
            'departemen' => 'Produksi',
            'email' => 'budi@contoh.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan'
        ]);

        User::create([
            'name' => 'Siti Pemimpin',
            'no_karyawan' => 'P001',
            'departemen' => 'Produksi',
            'email' => 'siti@contoh.com',
            'password' => Hash::make('password'),
            'role' => 'pemimpin_tim'
        ]);

        User::create([
            'name' => 'Andi Manajer',
            'no_karyawan' => 'M001',
            'departemen' => 'Produksi',
            'email' => 'andi@contoh.com',
            'password' => Hash::make('password'),
            'role' => 'manajer_bagian'
        ]);

        User::create([
            'name' => 'Rina Pengawas',
            'no_karyawan' => 'G001',
            'departemen' => 'Produksi',
            'email' => 'rina@contoh.com',
            'password' => Hash::make('password'),
            'role' => 'pengawas'
        ]);
    }
}
