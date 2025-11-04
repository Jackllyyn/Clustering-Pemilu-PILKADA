@extends('layouts.admin')

@section('title', 'List Data Partisipasi Pemilu')

@push('style')
<!-- CSS Libraries -->
<link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Partisipasi Pemilu</h1>
        </div>

        <div class="section-body">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">List Data Partisipasi Pemilu</h4>
                    <div class="d-flex align-items-center">
                        <form method="GET" action="{{ route('admin.pemilu.index') }}" id="perPageForm" class="form-inline pr-4">
                            <label for="per_page" class="mr-2">Tampilkan</label>
                            <select name="per_page" id="per_page" class="form-control form-control-sm" onchange="document.getElementById('perPageForm').submit();">
                                <option value="10" {{ $perPage == 10 ? 'selected' : '' }}>10</option>
                                <option value="20" {{ $perPage == 20 ? 'selected' : '' }}>20</option>
                                <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            </select>
                        </form>
                      <form action="{{ route('admin.pemilu.destroyAll') }}" method="POST" class="pr-3" id="deleteAllForm">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-danger" onclick="return confirmDelete(event)">
        Hapus Semua Data
    </button>
</form>

                        <div>
                            <a href="{{ route('admin.pemilu.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Data
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Kecamatan</th>
                                <th>Jumlah Desa</th>
                                <th>Jumlah TPS</th>
                                <th>Jumlah DPT</th>
                                <th>Tingkat Partisipasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pemilu as $index => $data)
                            <tr>
                                <td class="text-center">{{ $pemilu->firstItem() + $index }}</td>
                                <td>{{ $data->kecamatan }}</td>

                                <td class="text-center">{{ $data->jumlah_desa }}</td>
                                <td class="text-center">{{ $data->jumlah_tps }}</td>
                                <td class="text-center">{{ $data->jumlah_dpt }}</td>
                                <td class="text-center">{{ $data->tingkat_partisipasi }}</td>
                                <td class="text-center">
                                    <a href="{{ route('admin.pemilu.edit', $data->id) }}" class="btn btn-sm btn-warning mb-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.pemilu.destroy', $data->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted">Data partisipasi pemilu belum tersedia.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-3 d-flex justify-content-center">
                        {{ $pemilu->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<!-- JS Libraries -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>
<!-- Page Specific JS File -->
<script src="{{ asset('js/page/features-posts.js') }}"></script>
@endpush