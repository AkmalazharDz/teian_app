@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Daftar Ide Teian</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('teians.create') }}" class="btn btn-primary mb-3">+ Tambah Teian</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tema</th>
                <th>Klasifikasi</th>
                <th>Biaya Sebelum</th>
                <th>Biaya Sesudah</th>
                <th>Tanggal Implementasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($teians as $teian)
            <tr>
                <td>{{ $teian->id }}</td>
                <td>{{ $teian->tema }}</td>
                <td>{{ $teian->klasifikasi }}</td>
                <td>{{ $teian->biaya_sebelum }}</td>
                <td>{{ $teian->biaya_sesudah }}</td>
                <td>{{ $teian->tanggal_implementasi }}</td>
                <td>
                    <a href="{{ route('teians.show', $teian->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('teians.edit', $teian->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('teians.destroy', $teian->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
