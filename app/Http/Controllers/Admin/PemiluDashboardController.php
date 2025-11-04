<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClusteringIteration;
use Illuminate\Http\Request;

class PemiluDashboardController extends Controller
{
    public function index()
    {
        $lastIterasi = ClusteringIteration::max('iterasi');
        $statistik = ClusteringIteration::where('iterasi', $lastIterasi)
            ->groupBy('nama_klaster')
            ->selectRaw('nama_klaster, COUNT(*) as total_kecamatan')
            ->get();

        return view('pages.admin.dashboard', compact('statistik'));
    }

    public function pieChartData()
    {
        try {
            $lastIterasi = ClusteringIteration::max('iterasi');
            $data = ClusteringIteration::where('iterasi', $lastIterasi)
                ->groupBy('nama_klaster')
                ->selectRaw('nama_klaster, COUNT(*) as total_kecamatan')
                ->get();

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}