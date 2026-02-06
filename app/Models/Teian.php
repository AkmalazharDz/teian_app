<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teian extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tema',
        'klasifikasi',
        'biaya_sebelum',
        'waktu_sebelum',
        'area_kerja_sebelum',
        'tenaga_kerja_sebelum',
        'r5_sebelum',
        'safety_sebelum',
        'kualitas_produk_sebelum',
        'material_sisa_sebelum',
        'tanggal_implementasi',
        'biaya_sesudah',
        'waktu_sesudah',
        'area_kerja_sesudah',
        'tenaga_kerja_sesudah',
        'r5_sesudah',
        'safety_sesudah',
        'kualitas_produk_sesudah',
        'material_sisa_sesudah',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
