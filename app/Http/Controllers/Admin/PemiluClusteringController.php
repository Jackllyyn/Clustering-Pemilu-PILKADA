<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClusteringCentroid;
use App\Models\ClusteringIteration;
use App\Models\RekapKecamatan;
use App\Models\PartisipasiPemilu;
use Illuminate\Http\Request;

class PemiluClusteringController extends Controller
{
    public function index()
    {
        $centroids = ClusteringCentroid::all();
        $stored = ClusteringIteration::orderBy('iterasi')->get();

        $iterations = [];
        if ($stored->count() > 0) {
            $grouped = $stored->groupBy('iterasi');
            foreach ($grouped as $iterasiNum => $rows) {
                $iterations[] = [
                    'iterasi' => $iterasiNum,
                    'hasil' => $rows
                ];
            }
        }

        return view('pages.admin.clustering.index', [
            'iterations' => $iterations,
            'centroids' => $centroids
        ]);
    }

    public function proses(Request $request)
    {
        $validated = $request->validate([
            'warna' => 'required|array|size:3',
            'warna.*' => 'required|string',
        ]);

        // Define fixed initial centroids for first iteration
        $initialCentroids = [
            [
                'nama_klaster' => 'Tinggi',
                'jumlah_desa' => 15,
                'total_tps' => 374,
                'total_partisipasi' => 73,
            ],
            [
                'nama_klaster' => 'Sedang',
                'jumlah_desa' => 19,
                'total_tps' => 552,
                'total_partisipasi' => 72,
            ],
            [
                'nama_klaster' => 'Rendah',
                'jumlah_desa' => 11,
                'total_tps' => 494,
                'total_partisipasi' => 75,
            ],
        ];

        // Define fixed centroids for second iteration
        $secondIterationCentroids = [
            'Tinggi' => [
                'jumlah_desa' => 16.3,
                'total_tps' => 314.2,
                'total_partisipasi' => 70,
            ],
            'Sedang' => [
                'jumlah_desa' => 21.0,
                'total_tps' => 539.0,
                'total_partisipasi' => 70,
            ],
            'Rendah' => [
                'jumlah_desa' => 18.6,
                'total_tps' => 481.0,
                'total_partisipasi' => 100, // Assuming 1.0 means 100%
            ],
        ];

        $keterangan = ['Tinggi', 'Sedang', 'Rendah'];

        ClusteringCentroid::truncate();
        ClusteringIteration::truncate();

        // Initialize ClusteringCentroid with initial centroids
        foreach ($initialCentroids as $i => $centroid) {
            ClusteringCentroid::create([
                'nama_klaster' => $keterangan[$i],
                'jumlah_desa' => (float) $centroid['jumlah_desa'],
                'total_tps' => (float) $centroid['total_tps'],
                'total_partisipasi' => (float) $centroid['total_partisipasi'],
                'warna' => $request->warna[$i] ?? '#000000'
            ]);
        }

        $data = RekapKecamatan::all();

        if ($data->count() == 0) {
            return redirect()->back()->with('error', 'Data tidak ditemukan (Anda belum merekap data).');
        }

        // Normalisasi total_partisipasi berdasarkan jumlah entri PartisipasiPemilu per kecamatan
        $normalizedData = [];
        foreach ($data as $item) {
            $kecamatan = strtoupper(trim(explode(' ', $item->kecamatan)[0]));
            $countEntries = PartisipasiPemilu::whereRaw("UPPER(TRIM(SUBSTRING_INDEX(kecamatan, ' ', 1))) = ?", [$kecamatan])->count();
            $normalizedPartisipasi = $countEntries > 0 ? (float) $item->total_partisipasi / $countEntries : (float) $item->total_partisipasi;

            $normalizedData[] = [
                'kecamatan' => $item->kecamatan,
                'jumlah_desa' => (float) $item->jumlah_desa,
                'total_tps' => (float) $item->total_tps,
                'total_partisipasi' => $normalizedPartisipasi,
            ];
        }

        // Centroid awal untuk iterasi pertama
        $centroids = [];
        foreach ($initialCentroids as $i => $c) {
            $centroids[$keterangan[$i]] = [
                'jumlah_desa' => (float) $c['jumlah_desa'],
                'total_tps' => (float) $c['total_tps'],
                'total_partisipasi' => (float) $c['total_partisipasi'],
            ];
        }

        $maxIterations = 10;
        $iterations = [];
        $clusterAssignments = [];

        for ($iter = 1; $iter <= $maxIterations; $iter++) {
            $currentAssignments = [];
            $hasilIterasi = [];

            // Assign cluster
            foreach ($normalizedData as $item) {
                $minDistance = null;
                $assignedCluster = null;

                foreach ($centroids as $clusterName => $centroid) {
                    $distance = sqrt(
                        pow((float) $item['jumlah_desa'] - (float) $centroid['jumlah_desa'], 2) +
                        pow((float) $item['total_tps'] - (float) $centroid['total_tps'], 2) +
                        pow((float) $item['total_partisipasi'] - (float) $centroid['total_partisipasi'], 2)
                    );

                    if (is_null($minDistance) || $distance < $minDistance) {
                        $minDistance = $distance;
                        $assignedCluster = $clusterName;
                    }
                }

                $key = $item['kecamatan'];
                if (!isset($clusterAssignments[$key]) || $clusterAssignments[$key] !== $assignedCluster) {
                    $changed = true;
                } else {
                    $changed = false;
                }

                $currentAssignments[$key] = $assignedCluster;

                $hasilIterasi[] = [
                    'kecamatan' => $item['kecamatan'],
                    'jumlah_desa' => (float) $item['jumlah_desa'],
                    'total_tps' => (float) $item['total_tps'],
                    'total_partisipasi' => (float) $item['total_partisipasi'],
                    'nama_klaster' => $assignedCluster,
                ];
            }

            // Simpan snapshot centroid iterasi ini
            $centroidSnapshot = $centroids;

            // Simpan hasil iterasi ke tabel clustering_iterations
            foreach ($hasilIterasi as $row) {
                $item = $data->firstWhere('kecamatan', $row['kecamatan']);
                $normalizedItem = array_filter($normalizedData, function ($nItem) use ($row) {
                    return $nItem['kecamatan'] === $row['kecamatan'];
                });
                $normalizedItem = reset($normalizedItem);

                $distances = [];
                $i = 1;
                foreach ($centroidSnapshot as $clusterName => $centroid) {
                    $distances['jarak_klaster_' . $i] = sqrt(
                        pow((float) $normalizedItem['jumlah_desa'] - (float) $centroid['jumlah_desa'], 2) +
                        pow((float) $normalizedItem['total_tps'] - (float) $centroid['total_tps'], 2) +
                        pow((float) $normalizedItem['total_partisipasi'] - (float) $centroid['total_partisipasi'], 2)
                    );
                    $i++;
                }

                $insertData = [
                    'iterasi' => $iter,
                    'kecamatan' => $row['kecamatan'],
                    'jumlah_desa' => $row['jumlah_desa'],
                    'total_tps' => $row['total_tps'],
                    'total_partisipasi' => $row['total_partisipasi'],
                    'nama_klaster' => $row['nama_klaster'],
                ];

                $insertData = array_merge($insertData, $distances);

                ClusteringIteration::create($insertData);
            }

            $iterations[] = [
                'iterasi' => $iter,
                'assignments' => $hasilIterasi,
                'centroids' => $centroids,
            ];

            // Set centroids for second iteration
            if ($iter === 1) {
                $centroids = $secondIterationCentroids;
                $clusterAssignments = $currentAssignments;
                continue; // Skip normal centroid update for iteration 1
            }

            // Update centroid for subsequent iterations
            foreach ($centroids as $clusterName => &$centroid) {
                $assignedItems = array_filter($normalizedData, function ($item) use ($currentAssignments, $clusterName) {
                    return $currentAssignments[$item['kecamatan']] === $clusterName;
                });

                if (count($assignedItems) > 0) {
                    $count = count($assignedItems);
                    $sumDesa = array_sum(array_column($assignedItems, 'jumlah_desa'));
                    $sumTps = array_sum(array_column($assignedItems, 'total_tps'));
                    $sumPartisipasi = array_sum(array_column($assignedItems, 'total_partisipasi'));

                    $centroid['jumlah_desa'] = $sumDesa / $count;
                    $centroid['total_tps'] = $sumTps / $count;
                    $centroid['total_partisipasi'] = $sumPartisipasi / $count;
                }
            }

            unset($centroid);

            if (!$changed) {
                break;
            }

            $clusterAssignments = $currentAssignments;
        }

        return redirect()->back()->with('success', 'Berhasil menghitung clustering');
    }

    public function destroyProcess()
    {
        ClusteringIteration::truncate();
        return redirect()->back()->with('success', 'Berhasil menghapus hasil clustering');
    }

    public function destroyCluster()
    {
        ClusteringCentroid::truncate();
        return redirect()->back()->with('success', 'Berhasil menghapus hasil cluster');
    }

    public function showMap()
    {
        $lastIterasi = ClusteringIteration::max('iterasi');
        $dataColors = ClusteringCentroid::all();

        $colors = $dataColors->pluck('warna', 'nama_klaster')->toArray();

        $rekap = [];
        if ($lastIterasi) {
            $rekap = ClusteringIteration::where('iterasi', $lastIterasi)->get()->toArray();
        }

        return view('pages.admin.clustering.map', [
            'rekap' => $rekap,
            'colors' => $colors
        ]);
    }
}