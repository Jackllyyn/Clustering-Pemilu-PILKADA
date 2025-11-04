@extends('layouts.admin')

@section('title', 'Edit Data Partisipasi Pemilu')

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Edit Data Partisipasi Pemilu</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <form action="{{ route('admin.pemilu.update', $pemilu->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label>Tingkat Partisipasi</label>
                            <input type="text" name="tingkat_partisipasi" class="form-control" value="{{ $pemilu->tingkat_partisipasi }}" required>
                        </div>
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <input type="text" name="kecamatan" class="form-control" value="{{ $pemilu->kecamatan }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah TPS</label>
                            <input type="text" name="jumlah_tps" class="form-control" value="{{ $pemilu->jumlah_tps }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Desa</label>
                            <input type="text" name="jumlah_desa" class="form-control" value="{{ $pemilu->jumlah_desa }}" required>
                        </div>
                        <div class="form-group">
                            <label>Jumlah Daftar Pemilih Tetap</label>
                            <input type="text" name="jumlah_dpt" class="form-control" value="{{ $pemilu->jumlah_partisipasi }}" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label>Latitude</label>
                                <input type="text" name="latitude" class="form-control" value="{{ $pemilu->latitude }}" required>
                            </div>
                            <div class="form-group col-md-6">
                                <label>Longitude</label>
                                <input type="text" name="longitude" class="form-control" value="{{ $pemilu->longitude }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <a href="{{ route('admin.pemilu.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>
@endsection