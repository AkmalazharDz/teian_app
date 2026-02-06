<?php

namespace App\Http\Controllers;

use App\Models\Teian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeianController extends Controller
{
    public function index()
    {
        $teians = Teian::with('user')->get();
        return view('teians.index', compact('teians'));
    }

    public function show($id)
    {
        $teian = Teian::findOrFail($id);
        return view('teians.show', compact('teian'));
    }

    public function create()
    {
        return view('teians.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tema' => 'required|string|max:255',
            'klasifikasi' => 'required|in:pengetahuan_dasar,kasus_peningkatan,kasus_masalah',
        ]);

        Teian::create([
            'user_id' => Auth::id(),
            'tema' => $request->tema,
            'klasifikasi' => $request->klasifikasi,
            'biaya_sebelum' => $request->biaya_sebelum,
            'tanggal_implementasi' => $request->tanggal_implementasi,
            'biaya_sesudah' => $request->biaya_sesudah,
        ]);

        return redirect()->route('teians.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $teian = Teian::findOrFail($id);
        return view('teians.edit', compact('teian'));
    }

    public function update(Request $request, $id)
    {
        $teian = Teian::findOrFail($id);
        $teian->update($request->all());

        return redirect()->route('teians.index')->with('success', 'Data berhasil diupdate!');
    }

    public function destroy($id)
    {
        $teian = Teian::findOrFail($id);
        $teian->delete();

        return redirect()->route('teians.index')->with('success', 'Data berhasil dihapus!');
    }
}
