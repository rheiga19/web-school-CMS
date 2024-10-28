@extends('backend.layouts.app')

@section('title', 'Manajemen Event')

@section('content')
<div class="section-header">
    <h1>Manajemen Event</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Event</h4>
            <div class="card-header-action">
                <a href="#" class="btn btn-primary">Tambah Event Baru</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Seminar Pendidikan</td>
                            <td>20 April 2024</td>
                            <td>Aula Sekolah</td>
                            <td>
                                <a href="#" class="btn btn-info btn-sm" title="Detail"><i class="fas fa-eye"></i></a>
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
