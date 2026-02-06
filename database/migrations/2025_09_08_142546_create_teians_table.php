<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // Tema / ide
            $table->string('tema');

            // Klasifikasi teian
            $table->enum('klasifikasi', ['pengetahuan_dasar', 'kasus_peningkatan', 'kasus_masalah']);

            // --- Kondisi Sebelum Perbaikan ---
            $table->decimal('biaya_sebelum', 12, 2)->nullable();
            $table->string('waktu_sebelum')->nullable();      
            $table->decimal('area_kerja_sebelum', 8, 2)->nullable(); 
            $table->integer('tenaga_kerja_sebelum')->nullable();
            $table->boolean('r5_sebelum')->default(false);
            $table->boolean('safety_sebelum')->default(false);
            $table->boolean('kualitas_produk_sebelum')->default(false);
            $table->boolean('material_sisa_sebelum')->default(false);

            // --- Kondisi Setelah Perbaikan ---
            $table->date('tanggal_implementasi')->nullable();
            $table->decimal('biaya_sesudah', 12, 2)->nullable();
            $table->string('waktu_sesudah')->nullable();
            $table->decimal('area_kerja_sesudah', 8, 2)->nullable();
            $table->integer('tenaga_kerja_sesudah')->nullable();
            $table->boolean('r5_sesudah')->default(false);
            $table->boolean('safety_sesudah')->default(false);
            $table->boolean('kualitas_produk_sesudah')->default(false);
            $table->boolean('material_sisa_sesudah')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teians');
    }
};
