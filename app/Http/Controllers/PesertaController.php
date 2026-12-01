<?php
namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index()
    {
        $peserta = Peserta::orderBy('nomor_urut')->get();
        return view('admin.peserta.index', compact('peserta'));
    }

    public function create()
    {
        return view('admin.peserta.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_urut'         => 'required|integer|min:1',
            'skuo'               => 'required|string|max:50|unique:peserta,skuo',
            'amanah'             => 'required|string|max:255',
            'urutan'             => 'required|integer|min:1',
            'nama'               => 'required|string|max:255',
            'nama_lengkap'       => 'required|string|max:255',
            'keaktifan_pengurus' => 'required|string|max:100',
            'no_hp'              => 'nullable|string|max:20',
            'domisili'           => 'nullable|string|max:255',
            'marhalah'           => 'required|string|max:100',
        ]);

        Peserta::create($validated);

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function edit(Peserta $peserta)
    {
        return view('admin.peserta.edit', compact('peserta'));
    }

    public function update(Request $request, Peserta $peserta)
    {
        $validated = $request->validate([
            'nomor_urut'         => 'required|integer|min:1',
            'skuo'               => 'required|string|max:50|unique:peserta,skuo,' . $peserta->id,
            'amanah'             => 'required|string|max:255',
            'urutan'             => 'required|integer|min:1',
            'nama'               => 'required|string|max:255',
            'nama_lengkap'       => 'required|string|max:255',
            'keaktifan_pengurus' => 'required|string|max:100',
            'no_hp'              => 'nullable|string|max:20',
            'domisili'           => 'nullable|string|max:255',
            'marhalah'           => 'required|string|max:100',
        ]);

        $peserta->update($validated);

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Peserta $peserta)
    {
        $peserta->delete();

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Peserta berhasil dihapus.');
    }
}
