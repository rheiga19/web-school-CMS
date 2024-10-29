@extends('backend.layouts.app')

@section('title', 'Manajemen Gallery Foto')

@section('content')
<div class="section-header">
    <h1>Manajemen Gallery Foto</h1>
</div>

<div class="section-body">
    <!-- Tabel Gallery Foto -->
    <div class="card">
        <div class="card-header">
            <h4>Daftar Gallery Foto</h4>
            <div class="card-header-action">
                <a href="{{route('dashboard.galleryfoto.add')}}" class="btn btn-primary">Tambah Foto Baru</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="galleryTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Status</th>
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
                            <td><span class="badge badge-success">Aktif</span></td>
                            <td>
                                <a href="#" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                <a href="#" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a>
                                <a href="#" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kategori Gallery Section -->
    <div class="row">
        <!-- Form Tambah Kategori Gallery -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4>Tambah Kategori Gallery</h4>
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

        <!-- Tabel Kategori Gallery -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Daftar Kategori Gallery</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped" id="categoryGalleryTable">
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
                                    <td>Dokumentasi</td>
                                    <td>Kategori untuk dokumentasi kegiatan</td>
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
        $('#galleryTable').DataTable();
        $('#categoryGalleryTable').DataTable();
    });
</script>
@endpush
