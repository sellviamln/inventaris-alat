<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // ================= ADMIN =================
    public function admin()
    {
        $totalPetugas = User::where('role', 'petugas')->count();
        $totalKategori = Kategori::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();

        $menunggu = Peminjaman::where('status', 'menunggu')->count();
        $disetujui = Peminjaman::where('status', 'disetujui')->count();

        return view('admin.dashboard', compact(
            'totalPetugas',
            'totalKategori',
            'totalPeminjaman',
            'totalPengembalian',
            'menunggu',
            'disetujui'
        ));
    }

    // ================= PETUGAS =================
    public function petugas()
{
    $totalPeminjaman = Peminjaman::count();
    $totalPengembalian = Pengembalian::count();

    $menunggu = Peminjaman::where('status', 'menunggu')->count();
    $disetujui = Peminjaman::where('status', 'disetujui')->count();

    return view('petugas.dashboard', compact(
        'totalPeminjaman',
        'totalPengembalian',
        'menunggu',
        'disetujui'
    ));
}

// ================= PEMINJAM =================
public function peminjam()
{
    $userId = auth()->id();

    $totalAlat = \App\Models\Alat::where('kondisi', 'tersedia')->count();

    $totalPeminjaman = \App\Models\Peminjaman::where('user_id', $userId)->count();

    $menunggu = \App\Models\Peminjaman::where('user_id', $userId)
                    ->where('status', 'menunggu')
                    ->count();

    $disetujui = \App\Models\Peminjaman::where('user_id', $userId)
                    ->where('status', 'disetujui')
                    ->count();

    return view('peminjam.dashboard', compact(
        'totalAlat',
        'totalPeminjaman',
        'menunggu',
        'disetujui'
    ));
}
}