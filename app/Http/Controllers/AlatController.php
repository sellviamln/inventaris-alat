<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\LogAktivitasController;
use Illuminate\Support\Facades\Auth;

class AlatController extends Controller
{
    public function index()
    {
        $alat = Alat::with('kategori')->latest()->get();
        return view('admin.alat.index', compact('alat'));
    }

    public function create()
    {
        $kategori = Kategori::all();
        return view('admin.alat.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kategori_id' => 'required|exists:kategori,id',
            'kondisi' => 'required|in:baik,rusak',
            'status' => 'required|in:tersedia,dipinjam',
            'stock' => 'required|integer|min:0'
        ]);

        $alat = Alat::create($request->all());

        // ✅ Simpan log aktivitas
        LogAktivitasController::simpan(
            Auth::user()->name . ' menambahkan alat: ' . $alat->nama_alat,
            Auth::id()
        );

        return redirect()->route('admin.alat.index')
            ->with('success', 'Alat berhasil ditambahkan');
    }

    public function edit($id)
    {
        $alat = Alat::findOrFail($id);
        $kategori = Kategori::all();

        // ✅ Simpan log aktivitas (sebelum user menyimpan perubahan, bisa juga setelah update)
        LogAktivitasController::simpan(
            Auth::user()->name . ' membuka form edit alat: ' . $alat->nama_alat,
            Auth::id()
        );

        return view('admin.alat.edit', compact('alat','kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_alat' => 'required',
            'kondisi' => 'required|in:baik,rusak',
            'status' => 'required|in:tersedia,dipinjam',
            'stock' => 'required|integer|min:0'
        ]);

        $alat = Alat::findOrFail($id);
        $alat->update($request->all());

        // ✅ Simpan log aktivitas setelah update
        LogAktivitasController::simpan(
            Auth::user()->name . ' mengedit alat: ' . $alat->nama_alat,
            Auth::id()
        );

        return redirect()->route('admin.alat.index')
            ->with('success', 'Alat berhasil diperbarui');
    }

    public function destroy($id)
    {
        $alat = Alat::findOrFail($id);

        // Ambil nama dulu sebelum dihapus
        $namaAlat = $alat->nama_alat;
        $alat->delete();

        // ✅ Simpan log aktivitas
        LogAktivitasController::simpan(
            Auth::user()->name . ' menghapus alat: ' . $namaAlat,
            Auth::id()
        );

        return redirect()->route('admin.alat.index')
            ->with('success', 'Alat berhasil dihapus');
    }
}