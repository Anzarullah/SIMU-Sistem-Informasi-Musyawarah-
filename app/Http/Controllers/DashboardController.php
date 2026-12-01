<?php
namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Peserta;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPeserta  = Peserta::count();
        $totalJadwal   = Jadwal::count();
        $jadwalSelesai = Jadwal::where('status', 'Selesai')->count();
        $jadwalBelum   = Jadwal::where('status', 'Belum')->count();

        $jadwalTerbaru = Jadwal::withCount([
            'presensi as hadir_count' => function ($q) {
                $q->where('status_kehadiran', 'Hadir');
            },
        ])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalPeserta',
            'totalJadwal',
            'jadwalSelesai',
            'jadwalBelum',
            'jadwalTerbaru'
        ));
    }
}
