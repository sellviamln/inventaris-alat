<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;

class PengembalianController extends Controller
{
    /**
     * Tampilkan halaman form pengembalian
     */
   public function create($peminjaman_id)
{
    $peminjaman = Peminjaman::with(['user', 'alat'])->findOrFail($peminjaman_id);
    return view('admin.pengembalian.create', compact('peminjaman'));
}
    /**
     * Simpan pengembalian
     */
    public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'peminjaman_id' => 'required|exists:peminjaman,id',
        'tanggal_kembali' => 'required|date',
        'kondisi_kembali' => 'required|string',
    ]);

    // Ambil data peminjaman
    $peminjaman = Peminjaman::findOrFail($request->peminjaman_id);

    // Hitung selisih hari telat
    $tanggalJadwal = $peminjaman->tanggal_kembali; // jadwal seharusnya
    $tanggalSebenarnya = $request->tanggal_kembali; // tanggal dikembalikan
    $dendaPerHari = 5000;

    $selisihHari = ceil((strtotime($tanggalSebenarnya) - strtotime($tanggalJadwal)) / (60 * 60 * 24));
    $denda = $selisihHari > 0 ? $selisihHari * $dendaPerHari : 0;

    // Tentukan status otomatis
    $status = $denda > 0 ? 'denda' : 'selesai';

    // Simpan ke tabel pengembalian
    $pengembalian = new Pengembalian();
    $pengembalian->id_peminjaman = $request->peminjaman_id; // sesuai schema
    $pengembalian->tanggal_kembali = $tanggalSebenarnya;
    $pengembalian->kondisi_kembali = $request->kondisi_kembali;
    $pengembalian->denda = $denda;
    $pengembalian->status = $status;
    $pengembalian->save();

    LogAktivitas::create([
    'user_id' => auth()->id(),
    'aktivitas' => auth()->user()->name . 
        ' memproses pengembalian alat ' . 
        $peminjaman->alat->nama_alat .
        ' dengan denda Rp' . number_format($denda,0,',','.')
]);

    return redirect()->route('admin.pengembalian.index')
                     ->with('success', "Pengembalian berhasil. Denda: Rp" . number_format($denda,0,',','.'));
}

    /**
     * Tampilkan daftar pengembalian
     */
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman.user', 'peminjaman.alat')
    ->orderBy('created_at', 'desc')
    ->get();
        return view('admin.pengembalian.index', compact('pengembalian'));
    }

    /**
     * Tampilkan detail pengembalian
     */
    public function show($id)
    {
        $pengembalian = Pengembalian::with('peminjaman')->findOrFail($id);
        return view('admin.pengembalian.show', compact('pengembalian'));
    }

    public function destroy($id)
{
    $pengembalian = Pengembalian::findOrFail($id);

    $pengembalian->delete();

    LogAktivitas::create([
    'user_id' => auth()->id(),
    'aktivitas' => auth()->user()->name . 
        ' menghapus data pengembalian ID ' . $pengembalian->id
]);

    return redirect()->route('admin.pengembalian.index')
                     ->with('success', 'Data pengembalian berhasil dihapus.');
}
}