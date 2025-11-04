@extends('layouts.admin')

@section('title', 'Tambah Data Partisipasi Pemilu')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Tambah Data Partisipasi Pemilu</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah Data Partisipasi Pemilu (Manual)</h4>
                </div>
                <form action="{{ route('admin.pemilu.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                                            <div class="form-group">
                            <label>Tingkat Partisipasi</label>
                            <input type="text" name="tingkat_partisipasi" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" required>
                        </div>
                                <div class="form-group">
                            <label>Jumlah TPS</label>
                            <input type="text" name="jumlah_tps" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Desa</label>
                            <input type="text" name="jumlah_desa" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Daftar Pemilih Tetap</label>
                            <input type="text" name="jumlah_dpt" class="form-control" required>
                        </div>
                                         <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Simpan Manual</button>
                    </div>
                </form>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h4>Import Data Partisipasi Pemilu dari Excel</h4>
                </div>
                <form action="{{ route('admin.pemilu.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label>Pilih File Excel</label>
                            <input type="file" name="file" class="form-control" accept=".xlsx,.xls" required>
                            <small class="text-muted">Format file: .xlsx atau .xls</small>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-file-upload"></i> Import Excel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection