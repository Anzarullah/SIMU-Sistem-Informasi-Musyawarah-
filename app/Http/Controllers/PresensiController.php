<?php
namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Peserta;
use App\Models\Presensi;
use Illuminate\Http\Request;

class PresensiController extends Controller
{
    // ─── Public: Form Presensi ──────────────────────────────────

    public function showForm($jadwal_id)
    {
        $jadwal = Jadwal::findOrFail($jadwal_id);
        return view('public.presensi.form', compact('jadwal'));
    }

    public function store(Request $request, $jadwal_id)
    {
        $jadwal = Jadwal::findOrFail($jadwal_id);

        $validated = $request->validate([
            'nama'             => 'required|string|max:255',
            'skuo_cabang'      => 'required|string|max:100',
            'status_kehadiran' => 'required|in:Hadir,Tidak Hadir,Izin',
        ]);

        // Cek apakah peserta dengan SKUO ini ada di database
        $peserta = Peserta::where('skuo', $validated['skuo_cabang'])->first();

        if ($peserta) {
            // Cek duplikasi presensi
            $existing = Presensi::where('peserta_id', $peserta->id)
                ->where('jadwal_id', $jadwal->id)
                ->first();

            if ($existing) {
                return back()->withErrors([
                    'skuo_cabang' => 'Presensi untuk jadwal ini sudah pernah diisi dengan SKUO tersebut.',
                ])->withInput();
            }

            // Simpan presensi dengan peserta_id
            Presensi::create([
                'peserta_id'       => $peserta->id,
                'jadwal_id'        => $jadwal->id,
                'nama'             => $validated['nama'],
                'skuo_cabang'      => $validated['skuo_cabang'],
                'status_kehadiran' => $validated['status_kehadiran'],
                'waktu_pengisian'  => now(),
            ]);
        } else {
            // Peserta tidak ditemukan di database — tolak presensi
            return back()->withErrors([
                'skuo_cabang' => 'SKUO/Cabang tidak ditemukan dalam daftar peserta terdaftar.',
            ])->withInput();
        }

        return redirect()->route('presensi.sukses');
    }

    public function sukses()
    {
        return view('public.presensi.sukses');
    }

    // ─── Admin: Tampilan Data Presensi ──────────────────────────

    public function index($jadwal_id)
    {
        $jadwal   = Jadwal::findOrFail($jadwal_id);
        $presensi = Presensi::where('jadwal_id', $jadwal->id)
            ->orderBy('waktu_pengisian', 'desc')
            ->get();

        $totalPeserta = Peserta::count();
        $jumlahHadir  = $presensi->where('status_kehadiran', 'Hadir')->count();
        $jumlahTidak  = $presensi->where('status_kehadiran', 'Tidak Hadir')->count();
        $jumlahIzin   = $presensi->where('status_kehadiran', 'Izin')->count();
        $persentase   = $totalPeserta > 0
            ? round(($jumlahHadir / $totalPeserta) * 100, 1)
            : 0;

        return view('admin.presensi.index', compact(
            'jadwal',
            'presensi',
            'totalPeserta',
            'jumlahHadir',
            'jumlahTidak',
            'jumlahIzin',
            'persentase'
        ));
    }
}
