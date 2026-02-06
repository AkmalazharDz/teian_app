@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Detail Teian</h2>

    <table class="table table-bordered">
        <tr><th>ID</th><td>{{ $teian->id }}</td></tr>
        <tr><th>Tema</th><td>{{ $teian->tema }}</td></tr>
        <tr><th>Klasifikasi</th><td>{{ $teian->klasifikasi }}</td></tr>
        <tr><th>Biaya Sebelum</th><td>{{ $teian->biaya_sebelum }}</td></tr>
        <tr><th>Biaya Sesudah</th><td>{{ $teian->biaya_sesudah }}</td></tr>
        <tr><th>Tanggal Implementasi</th><td>{{ $teian->tanggal_implementasi }}</td></tr>
    </table>

    <a href="{{ route('teians.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection
