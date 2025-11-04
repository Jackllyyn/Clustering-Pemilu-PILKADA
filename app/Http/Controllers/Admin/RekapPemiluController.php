<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartisipasiPemilu;
use App\Models\RekapKecamatan;
use Illuminate\Http\Request;

class RekapPemiluController extends Controller
{
    public function index()
    {
        $rekap = RekapKecamatan::orderBy('kecamatan')->get();

        return view('pages.admin.pemilu.recap', compact('rekap'));
    }

    public function proses(Request $request)
    {
        if (RekapKecamatan::count() > 0) {
            RekapKecamatan::truncate();
        }

        $pemilu = PartisipasiPemilu::all();

        $rekap = [];

        foreach ($pemilu as $p) {
            // Ambil kata pertama dari kolom kecamatan
            $kecamatan = strtoupper(trim(explode(' ', $p->kecamatan ?? 'TIDAK DIKETAHUI')[0]));

            if (!isset($rekap[$kecamatan])) {
                $rekap[$kecamatan] = [
                    'jumlah_desa' => 0,
                    'total_tps' => 0,
                    'total_partisipasi' => 0,
                ];
            }

            $rekap[$kecamatan]['jumlah_desa'] += (int) $p->jumlah_desa;
            $rekap[$kecamatan]['total_tps'] += (int) $p->jumlah_tps;
            // Hitung persentase partisipasi: (tingkat_partisipasi / jumlah_dpt) * 100
            $persentase = $p->jumlah_dpt > 0 ? ((float) $p->tingkat_partisipasi / (float) $p->jumlah_dpt) * 100 : 0;
            $rekap[$kecamatan]['total_partisipasi'] += $persentase;
        }

        foreach ($rekap as $namaKec => $data) {
            RekapKecamatan::create([
                'kecamatan' => $namaKec,
                'jumlah_desa' => $data['jumlah_desa'],
                'total_tps' => $data['total_tps'],
                'total_partisipasi' => $data['total_partisipasi'],
            ]);
        }

        return redirect()->back()->with('success', 'Data rekap berhasil diperbarui.');
    }
}