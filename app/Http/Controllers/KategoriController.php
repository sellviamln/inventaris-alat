<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use App\Http\Controllers\LogAktivitasController;
use Illuminate\Support\Facades\Auth;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = Kategori::latest()->get();
        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255',
            'keterangan' => 'nullable|max:500',
        ]);

        $kategori = Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'keterangan' => $request->keterangan,
        ]);

        // ✅ Simpan log aktivitas dengan user_id
        LogAktivitasController::simpan(
            Auth::user()->name . ' menambahkan kategori: ' . $kategori->nama_kategori,
            Auth::id()
        );

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required|max:255',
            'keterangan' => 'nullable|max:500',
        ]);

        $kategori = Kategori::findOrFail($id);
        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'keterangan' => $request->keterangan,
        ]);

        // ✅ Simpan log aktivitas
        LogAktivitasController::simpan(
            Auth::user()->name . ' mengedit kategori: ' . $kategori->nama_kategori,
            Auth::id()
        );

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);

        // ✅ Simpan log aktivitas sebelum hapus
        LogAktivitasController::simpan(
            Auth::user()->name . ' menghapus kategori: ' . $kategori->nama_kategori,
            Auth::id()
        );

        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus');
    }
}