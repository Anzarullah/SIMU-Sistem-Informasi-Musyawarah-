<?php
namespace App\Http\Controllers;

use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::latest()->get();
        return view('admin.jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        return view('admin.jadwal.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_organisasi' => 'required|string|max:255',
            'mph_ke'          => 'required|integer|min:1',
            'mode'            => 'required|in:Online,Offline',
            'tanggal'         => 'required|date',
            'hari'            => 'required|string|max:20',
            'status'          => 'required|in:Selesai,Belum',
        ]);

        Jadwal::create($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function edit(Jadwal $jadwal)
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'nama_organisasi' => 'required|string|max:255',
            'mph_ke'          => 'required|integer|min:1',
            'mode'            => 'required|in:Online,Offline',
            'tanggal'         => 'required|date',
            'hari'            => 'required|string|max:20',
            'status'          => 'required|in:Selesai,Belum',
        ]);

        $jadwal->update($validated);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        $jadwal = Jadwal::findOrFail($id);
        $jadwal->update([
            'status'     => 'Selesai',
            'selesai_at' => now(),
        ]);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Status jadwal berhasil diubah menjadi Selesai.');
    }
}
