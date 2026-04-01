<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index()
    {
        $logs = LogAktivitas::with('user')
            ->orderBy('waktu', 'desc')
            ->get();

        return view('admin.logaktivitas', compact('logs'));
    }

    /* =====================================
       SIMPAN LOG (BISA DIPANGGIL DARI CONTROLLER LAIN)
    ===================================== */
    // Menyimpan log, bisa menerima user_id sebagai parameter
  public static function simpan(string $aktivitas, int $userId)
{
    LogAktivitas::create([
        'user_id' => $userId,
        'aktivitas' => $aktivitas,
        'waktu' => now(),
    ]);
}

    /* =====================================
       HAPUS SATU LOG
    ===================================== */
    public function destroy($id)
    {
        $log = LogAktivitas::findOrFail($id);
        $log->delete();

        return back()->with('success', 'Log berhasil dihapus');
    }

    /* =====================================
       HAPUS SEMUA LOG
    ===================================== */
    public function clear()
    {
        LogAktivitas::truncate();

        return back()->with('success', 'Semua log berhasil dihapus');
    }
}