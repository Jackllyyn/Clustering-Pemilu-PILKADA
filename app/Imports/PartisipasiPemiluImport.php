<?php

namespace App\Imports;

use App\Models\PartisipasiPemilu;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PartisipasiPemiluImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new PartisipasiPemilu([
            'kecamatan'           => $row['kecamatan'],
            'jumlah_desa'         => $row['jumlah_desa'],
            'jumlah_tps'          => $row['jumlah_tps'],
            'jumlah_dpt'          => $row['pemilih_tetap'],
            'tingkat_partisipasi' => $row['tingkat_partisipasi'],
        ]);
    }
}