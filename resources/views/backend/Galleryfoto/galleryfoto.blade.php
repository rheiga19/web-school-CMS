@extends('backend.layouts.app')

@section('title', 'Manajemen Gallery Foto')

@section('content')
<div class="section-header">
    <h1>Manajemen Gallery Foto</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Gallery Foto</h4>
            <div class="card-header-action">
                <a href="#" class="btn btn-primary">Tambah Foto Baru</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>
                                <img src="{{ asset('placeholder.jpg') }}" alt="thumbnail" class="img-thumbnail" width="100">
                            </td>
                            <td>Kegiatan Sekolah</td>
                            <td>Dokumentasi</td>
                            <td>
                                <a href="#" class="btn btn-info btn-sm" title="Lihat"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="#" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.table').DataTable();
    });
</script>
@endpush
