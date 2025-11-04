<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClusteringIteration extends Model
{
    use HasFactory;

    protected $table = 'clustering_iterations';

    protected $fillable = [
        'iterasi',
        'kecamatan',
        'jumlah_desa',
        'total_tps',
        'total_partisipasi',
        'nama_klaster',
        'jarak_klaster_1',
        'jarak_klaster_2',
        'jarak_klaster_3',
        'jarak_klaster_4',
        'jarak_klaster_5',
    ];
}