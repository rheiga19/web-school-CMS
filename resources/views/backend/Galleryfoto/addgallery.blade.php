@extends('backend.layouts.app')

@section('title', 'Tambah Gallery Foto')

@section('content')
<div class="section-header">
    <h1>Tambah Foto Baru</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('dashboard.galleryfoto') }}">Gallery Foto</a></div>
        <div class="breadcrumb-item active">Tambah Foto</div>
    </div>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Form Tambah Foto</h4>
                </div>
                <div class="card-body">
                    <form action="#" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label>Judul Foto</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Upload Foto</label>
                            <div class="custom-file">
                                <input type="file" name="image" class="custom-file-input" id="customFile" accept="image/*" required>
                                <label class="custom-file-label" for="customFile">Pilih file</label>
                            </div>
                            <small class="form-text text-muted">Format: JPG, PNG, JPEG. Max: 2MB</small>
                        </div>

                        <div class="form-group">
                            <label>Kategori</label>
                            <select name="category" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="kegiatan">Kegiatan</option>
                                <option value="dokumentasi">Dokumentasi</option>
                                <option value="event">Event</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="publish">Publish</option>
                                <option value="private">Private</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">Simpan Foto</button>
                            <a href="{{ route('dashboard.galleryfoto') }}" class="btn btn-danger">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });
</script>
@endpush
