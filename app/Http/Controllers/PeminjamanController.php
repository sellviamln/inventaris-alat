<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index()
{
    $peminjaman = Peminjaman::with(['user','alat'])->latest()->paginate(10);
    return view('admin.peminjaman.index', compact('peminjaman'));
}
    public function create()
{
    $users = User::all();
    $alat = Alat::where('status','tersedia')->get();

    return view('admin.peminjaman.create', compact('users','alat'));
}
   public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'alat_id' => 'required',
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali' => 'required|date',
        'status' => 'required'
    ]);

    $alat = Alat::findOrFail($request->alat_id);

    // Cek stok cukup atau tidak
    if ($request->status == 'disetujui') {

        if ($alat->stock <= 0) {
            return back()->with('error', 'Stok alat tidak tersedia!');
        }

        // Kurangi stok
        $alat->stock -= 1;
        $alat->save();
    }

    Peminjaman::create([
        'user_id' => $request->user_id,
        'alat_id' => $request->alat_id,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'tanggal_kembali' => $request->tanggal_kembali,
        'status' => $request->status,
    ]);

    return redirect()->route('admin.peminjaman.index')
                     ->with('success', 'Data peminjaman berhasil ditambahkan');
}
    public function edit($id)
{
    $peminjaman = Peminjaman::findOrFail($id);
    $users = User::where('role','peminjam')->get();
    $alat = Alat::all();

    return view('admin.peminjaman.edit', compact('peminjaman','users','alat'));
}
    public function update(Request $request, $id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    $request->validate([
        'tanggal_pinjam' => 'required|date',
        'tanggal_kembali' => 'required|date|after:tanggal_pinjam',
        'status' => 'required|in:menunggu,disetujui,ditolak'
    ]);

    $peminjaman->update($request->all());

    return redirect()->route('admin.peminjaman.index')
        ->with('success','Data peminjaman berhasil diupdate');
}
    public function destroy($id)
{
    $peminjaman = Peminjaman::findOrFail($id);

    // kembalikan kondisi alat jadi tersedia
    $peminjaman->alat->update([
        'kondisi' => 'tersedia'
    ]);

    $peminjaman->delete();

    return back()->with('success','Data peminjaman berhasil dihapus');
}
}
