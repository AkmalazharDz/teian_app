<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teian;
use App\Models\User;

class TeianSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('role', 'karyawan')->first();

        Teian::create([
            'user_id' => $user->id,
            'tema' => 'Perbaikan proses pengecatan plastik',
            'klasifikasi' => 'kasus_peningkatan',
            'biaya_sebelum' => 500000,
            'waktu_sebelum' => '2 jam',
            'area_kerja_sebelum' => 10.5,
            'tenaga_kerja_sebelum' => 3,
            'r5_sebelum' => true,
            'safety_sebelum' => false,
            'kualitas_produk_sebelum' => false,
            'material_sisa_sebelum' => true,
            'tanggal_implementasi' => now(),
            'biaya_sesudah' => 200000,
            'waktu_sesudah' => '1 jam',
            'area_kerja_sesudah' => 8.0,
            'tenaga_kerja_sesudah' => 2,
            'r5_sesudah' => true,
            'safety_sesudah' => true,
            'kualitas_produk_sesudah' => true,
            'material_sisa_sesudah' => false,
            'status' => 'pending'
        ]);
    }
}
