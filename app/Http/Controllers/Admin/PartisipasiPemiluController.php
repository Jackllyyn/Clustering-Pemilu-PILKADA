<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartisipasiPemilu;
use Illuminate\Http\Request;

class PartisipasiPemiluController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $pemilu = PartisipasiPemilu::orderBy('created_at', 'desc')->paginate($perPage)->withQueryString();
        return view('pages.admin.pemilu.index', compact('pemilu', 'perPage'));
    }

    public function create()
    {
        return view('pages.admin.pemilu.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'tingkat_partisipasi' => 'required|string',
       
        'jumlah_tps' => 'required|string',
        'jumlah_desa' => 'required|string',
        'jumlah_dpt' => 'required|string',
        'kecamatan' => 'required|string',
    ]);

    // Hapus atau komentari baris ini: dd($validated);
    PartisipasiPemilu::create($validated);

    return redirect()->route('admin.pemilu.index')->with('success', 'Data berhasil ditambahkan.');
}
    public function edit($id)
    {
        $pemilu = PartisipasiPemilu::findOrFail($id);
        return view('pages.admin.pemilu.edit', compact('pemilu'));
    }

    public function show($id)
    {
        $data = PartisipasiPemilu::findOrFail($id);
        return view('admin.pemilu.show', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tingkat_partisipasi' => 'required|string',
       
        'jumlah_tps' => 'required|string',
        'jumlah_desa' => 'required|string',
        'jumlah_dpt' => 'required|string',
        'kecamatan' => 'required|string',
        ]);

        $data = PartisipasiPemilu::findOrFail($id);
        $data->update($validated);

        return redirect()->route('admin.pemilu.index')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = PartisipasiPemilu::findOrFail($id);
        $data->delete();
        return redirect()->route('admin.pemilu.index')->with('success', 'Data berhasil dihapus.');
    }
    public function destroyAll()
    {
        PartisipasiPemilu::truncate();
        return redirect()->route('admin.pemilu.index')->with('success', 'Semua data berhasil dihapus.');
    }

}
