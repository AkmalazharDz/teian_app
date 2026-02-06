@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Edit Teian</h2>

    <form action="{{ route('teians.update', $teian->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tema / Ide</label>
            <input type="text" name="tema" class="form-control" value="{{ $teian->tema }}" required>
        </div>

        <div class="mb-3">
            <label>Klasifikasi</label>
            <select name="klasifikasi" class="form-control">
                <option value="pengetahuan_dasar" {{ $teian->klasifikasi == 'pengetahuan_dasar' ? 'selected' : '' }}>Pengetahuan Dasar</option>
                <option value="kasus_peningkatan" {{ $teian->klasifikasi == 'kasus_peningkatan' ? 'selected' : '' }}>Kasus Peningkatan</option>
                <option value="kasus_masalah" {{ $teian->klasifikasi == 'kasus_masalah' ? 'selected' : '' }}>Kasus Masalah</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Biaya Sebelum</label>
            <input type="number" step="0.01" name="biaya_sebelum" class="form-control" value="{{ $teian->biaya_sebelum }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Implementasi</label>
            <input type="date" name="tanggal_implementasi" class="form-control" value="{{ $teian->tanggal_implementasi }}">
        </div>

        <div class="mb-3">
            <label>Biaya Sesudah</label>
            <input type="number" step="0.01" name="biaya_sesudah" class="form-control" value="{{ $teian->biaya_sesudah }}">
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('teians.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
