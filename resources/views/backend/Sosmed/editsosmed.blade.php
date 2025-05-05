@extends('backend.layouts.app')

@section('title', 'Edit Sosial Media')

@section('content')
<div class="section-header">
    <div class="section-header-back">
        <a href="{{ route('dashboard.sosmed') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
    </div>
    <h1>Edit Sosial Media</h1>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Form Edit Sosial Media</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.sosmed.update', $sosmed->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Nama Sosial Media</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $sosmed->name) }}" required>
                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">URL</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url', $sosmed->url) }}" required>
                                @error('url')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="form-text text-muted">Contoh: https://facebook.com/gunacipta</small>
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Icon (Font Awesome Class)</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="text" name="icon" id="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon', $sosmed->icon) }}" required>
                                @error('icon')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="form-text text-muted">Contoh: fab fa-facebook, fab fa-twitter, dll.</small>
                                <div class="mt-2">
                                    <span>Preview Icon: </span>
                                    <i id="icon-preview" class="{{ $sosmed->icon }}"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status', $sosmed->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status', $sosmed->status) == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3"></label>
                            <div class="col-sm-12 col-md-7">
                                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                <a href="{{ route('dashboard.sosmed') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/modules/select2/dist/css/select2.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi Select2
        $('.select2').select2();
        
        // Preview icon saat input berubah
        $('#icon').on('input', function() {
            $('#icon-preview').attr('class', $(this).val());
        });
    });
</script>
@endpush
