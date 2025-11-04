<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartisipasiPemilu extends Model
{
    use HasFactory;

    protected $table = 'partisipasi_pemilu';

    protected $fillable = [
        'tingkat_partisipasi',
        'latitude',
        'longitude',
               'jumlah_tps',
        'jumlah_desa',
        'jumlah_dpt',
        'kecamatan'
    ];
}