<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\LogAktivitas;
use Barryvdh\DomPDF\Facade\Pdf;

class PersetujuanController extends Controller
{
    // =========================
    // HALAMAN PERSETUJUAN
    // =========================
    public function index()
    {
        $peminjaman = Peminjaman::where('status','menunggu')
                        ->with(['user','alat'])
                        ->get();

        return view('petugas.peminjaman.index', compact('peminjaman'));
    }

    // =========================
    // PROSES SETUJUI
    // =========================
    public function setujui($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        $peminjaman->status = 'disetujui';
        $peminjaman->save();

        if ($peminjaman->alat) {
            $peminjaman->alat->kondisi = 'dipinjam';
            $peminjaman->alat->save();
        }

        // ✅ LOG AKTIVITAS
    LogAktivitasController::simpan(
        auth()->user()->name . ' menyetujui peminjaman alat ' . $peminjaman->alat->nama_alat,
        auth()->id()
    );

        return redirect()->back()
            ->with('success','Peminjaman berhasil disetujui');
    }

    // =========================
    // MONITORING PENGEMBALIAN
    // =========================
    public function monitoring()
    {
        $pengembalian = Pengembalian::with([
                'peminjaman.user',
                'peminjaman.alat'
            ])->get();

        return view('petugas.pengembalian.index', compact('pengembalian'));
    }

    // =========================
    // HALAMAN LAPORAN
    // =========================
    public function laporan()
    {
        $peminjaman = Peminjaman::with([
                'user',
                'alat',
                'pengembalian'
            ])->get();

        return view('petugas.laporan.index', compact('peminjaman'));
    }

    // =========================
    // CETAK PDF
    // =========================
    public function cetak(Request $request)
    {
        $tanggal_awal = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;

        $peminjaman = Peminjaman::with(['user','alat'])
            ->whereBetween('tanggal_pinjam', [$tanggal_awal, $tanggal_akhir])
            ->get();

        $pengembalian = Pengembalian::with([
                'peminjaman.user',
                'peminjaman.alat'
            ])
            ->whereBetween('tanggal_kembali', [$tanggal_awal, $tanggal_akhir])
            ->get();

        $pdf = Pdf::loadView('petugas.laporan.cetak', compact(
            'peminjaman',
            'pengembalian',
            'tanggal_awal',
            'tanggal_akhir'
        ));

        // ✅ LOG CETAK LAPORAN
LogAktivitasController::simpan(
    auth()->user()->name . ' mencetak laporan dari ' . $tanggal_awal . ' sampai ' . $tanggal_akhir,
    auth()->id()
);

        return $pdf->download('laporan-petugas.pdf');
    }
}