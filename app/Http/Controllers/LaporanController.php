<?php
namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->input('periode');
        $bulan   = $request->input('bulan');
        $tahun   = $request->input('tahun');

        $query = Jadwal::with(['presensi' => function ($q) {
            $q->select('jadwal_id', 'status_kehadiran');
        }])->orderBy('tanggal', 'desc');

        if ($periode === 'bulanan' && $bulan && $tahun) {
            $query->whereMonth('tanggal', $bulan)->whereYear('tanggal', $tahun);
        } elseif ($periode === 'tahunan' && $tahun) {
            $query->whereYear('tanggal', $tahun);
        }

        $jadwal = $query->get()->map(function ($j) {
            $j->jumlah_hadir = $j->presensi->where('status_kehadiran', 'Hadir')->count();
            $j->jumlah_tidak = $j->presensi->where('status_kehadiran', 'Tidak Hadir')->count();
            return $j;
        });

        return view('admin.laporan.index', compact('jadwal', 'periode', 'bulan', 'tahun'));
    }
}
