@extends('backend.layouts.app')

@section('title', 'Manajemen Blog')

@section('content')
<div class="section-header">
    <h1>Manajemen Blog</h1>
</div>

<div class="section-body">
    <!-- Tabel Blog -->
    <div class="card">
        <div class="card-header">
            <h4>Daftar Blog</h4>
            <div class="card-header-action">
                <a href="{{ route('dashboard.blog.add') }}" class="btn btn-primary">Tambah Blog Baru</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="blogTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Blog Pertama</td>
                            <td>Berita</td>
                            <td><span class="badge badge-success">Published</span></td>
                            <td>20 Jan 2024</td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kategori Section -->
    <div class="row">
        <!-- Form Tambah Kategori -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah Kategori</h4>
                </div>
                <div class="card-body">
                    <form action="#" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Kategori -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Daftar Kategori</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="categoryTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Berita</td>
                                    <td>Kategori untuk berita</td>
                                    <td>
                                        <a href="#" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                        <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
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
        $('#blogTable').DataTable();
        $('#categoryTable').DataTable();
    });
</script>
@endpush
