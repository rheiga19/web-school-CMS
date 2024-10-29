@extends('backend.layouts.app')

@section('title', 'Tambah Video')

@section('content')
<div class="section-header">
    <h1>Tambah Video Baru</h1>
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('dashboard.video') }}">Video Gallery</a></div>
        <div class="breadcrumb-item active">Tambah Video</div>
    </div>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Form Tambah Video</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.video.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label>Judul Video</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>URL Video (Embed)</label>
                            <input type="text" name="video_url" class="form-control" placeholder="https://www.youtube.com/embed/..." required>
                            <small class="form-text text-muted">
                                Masukkan URL embed video YouTube (contoh: https://www.youtube.com/embed/VIDEO_ID)
                            </small>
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
                            <button type="submit" class="btn btn-primary">Simpan Video</button>
                            <a href="{{ route('dashboard.video') }}" class="btn btn-danger">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
