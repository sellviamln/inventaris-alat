<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    // =========================
    // DAFTAR ALAT
    // =========================
    public function alat()
    {
        // Ambil alat + hitung sedang dipinjam
        $alat = Alat::withCount([
            'peminjaman as sedang_dipinjam' => function ($query) {
                $query->where('status', 'disetujui')
                      ->whereDoesntHave('pengembalian'); // belum dikembalikan
            }
        ])->get();

        // Hitung stock tersedia = stock awal - sedang dipinjam
        foreach ($alat as $a) {
            $a->stock_tersedia = $a->stock - $a->sedang_dipinjam;
        }

        return view('peminjam.alat.index', compact('alat'));
    }

    // =========================
    // RIWAYAT PEMINJAMAN
    // =========================
    public function peminjaman()
    {
        $peminjaman = Peminjaman::with('alat')
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->get();

        return view('peminjam.peminjaman.index', compact('peminjaman'));
    }

    // =========================
    // FORM AJUKAN PEMINJAMAN
    // =========================
    public function create($alat_id)
    {
        $alat = Alat::findOrFail($alat_id);
        return view('peminjam.peminjaman.create', compact('alat'));
    }

    // =========================
    // SIMPAN PEMINJAMAN
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'alat_id' => 'required|exists:alat,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam'
        ]);

        $alat = Alat::findOrFail($request->alat_id);

        // Cek stock sebelum diajukan
        $sedang_dipinjam = $alat->peminjaman()
                                 ->where('status', 'disetujui')
                                 ->whereDoesntHave('pengembalian')
                                 ->count();

        $stock_tersedia = $alat->stock - $sedang_dipinjam;

        if ($stock_tersedia <= 0) {
            return redirect()->back()->with('error','Stock alat tidak tersedia');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'alat_id' => $request->alat_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'menunggu'
        ]);

       LogAktivitas::create([
    'user_id' => auth()->id(),
    'aktivitas' => auth()->user()->name .
        ' mengajukan peminjaman alat ' . $alat->nama_alat,
    'waktu' => now()
]);


        return redirect()->route('peminjam.peminjaman.index')
            ->with('success','Peminjaman berhasil diajukan');
    }

    // =========================
    // AJUKAN PENGEMBALIAN
    // =========================
    public function pengembalian()
    {
        $peminjaman = Peminjaman::with('alat')
        ->where('user_id', auth()->id())
        ->where('status', 'disetujui')
        ->whereDoesntHave('pengembalian')
        ->get();

    return view('peminjam.pengembalian.index', compact('peminjaman'));
    }

public function kembalikan($id)
{
    $peminjaman = Peminjaman::with('alat')
        ->where('id', $id)
        ->where('user_id', auth()->id())
        ->firstOrFail();

    if ($peminjaman->status !== 'disetujui') {
        return back()->with('error', 'Status tidak valid untuk pengembalian.');
    }

    $hariTerlambat = 0;

    if (now()->greaterThan($peminjaman->tanggal_kembali)) {
        $hariTerlambat = now()->diffInDays($peminjaman->tanggal_kembali);
    }

    $denda = $hariTerlambat * 1000;

    Pengembalian::create([
        'id_peminjaman'   => $peminjaman->id,
        'tanggal_kembali' => now(),
        'kondisi_kembali' => 'baik',
        'denda'           => $denda,
    ]);

    $peminjaman->update([
        'status' => 'selesai'
    ]);

    $peminjaman->alat->update([
        'kondisi' => 'tersedia'
    ]);

    LogAktivitas::create([
    'user_id' => auth()->id(),
    'aktivitas' => auth()->user()->name . 
        ' mengembalikan alat ' . 
        $peminjaman->alat->nama_alat .
        ' dengan denda Rp' . number_format($denda,0,',','.'),
    'waktu' => now()
]);

    return redirect()->route('peminjam.pengembalian.index')
        ->with('success', 'Alat berhasil dikembalikan!');
}
    
}