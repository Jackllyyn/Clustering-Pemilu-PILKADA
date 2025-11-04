<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ClusteringCentroid;
use App\Models\ClusteringIteration;
use App\Models\PartisipasiPemilu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PemiluHomeController extends Controller
{
    public function getLocations()
    {
        try {
            $data = PartisipasiPemilu::select(
                'tingkat_partisipasi',
                'jumlah_tps',
                'jumlah_desa',
                'jumlah_dpt',
                'kecamatan',
                \DB::raw('IF(jumlah_dpt > 0, (tingkat_partisipasi / jumlah_dpt) * 100, 0) as persentase_partisipasi')
            )->get();

            // Format persentase_partisipasi to two decimal places
            $data = $data->map(function ($item) {
                $item->persentase_partisipasi = number_format($item->persentase_partisipasi, 2);
                return $item;
            });

            return response()->json($data);
        } catch (\Exception $e) {
            Log::error('Error in getLocations: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch locations'], 500);
        }
    }

    public function showMapUser()
    {
        try {
            $lastIterasi = ClusteringIteration::max('iterasi');
            $dataColors = ClusteringCentroid::all();

            $colors = $dataColors->pluck('warna', 'nama_klaster')->toArray();

            $rekap = [];
            if ($lastIterasi) {
                $rekap = ClusteringIteration::where('iterasi', $lastIterasi)->get()->map(function ($item) {
                    // Format total_partisipasi to two decimal places with percentage
                    $item->total_partisipasi = number_format($item->total_partisipasi, 2) . '%';
                    return $item;
                })->toArray();
            } else {
                return back()->with('error', 'Belum ada data clustering');
            }

            return response()->json([
                'data' => $rekap,
                'colors' => $colors
            ]);
        } catch (\Exception $e) {
            Log::error('Error in showMapUser: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load map data'], 500);
        }
    }
}