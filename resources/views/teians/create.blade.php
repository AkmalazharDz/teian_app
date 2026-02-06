@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Buat Teian Baru</h2>

    <form action="{{ route('teians.store') }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="1">

        <div class="mb-3">
            <label>Tema / Ide</label>
            <input type="text" name="tema" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Klasifikasi</label>
            <select name="klasifikasi" class="form-control">
                <option value="pengetahuan_dasar">Pengetahuan Dasar</option>
                <option value="kasus_peningkatan">Kasus Peningkatan</option>
                <option value="kasus_masalah">Kasus Masalah</option>
            </select>
        </div>

        <h5>Kondisi Sebelum Perbaikan</h5>
        <div class="mb-3">
            <label>Biaya Sebelum</label>
            <input type="number" step="0.01" name="biaya_sebelum" class="form-control">
        </div>

        <h5>Kondisi Sesudah Perbaikan</h5>
        <div class="mb-3">
            <label>Tanggal Implementasi</label>
            <input type="date" name="tanggal_implementasi" class="form-control">
        </div>
        <div class="mb-3">
            <label>Biaya Sesudah</label>
            <input type="number" step="0.01" name="biaya_sesudah" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('teians.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
