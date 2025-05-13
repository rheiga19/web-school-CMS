@extends('backend.layouts.app')

@section('title', 'Tambah Sosial Media')

@section('content')
<div class="section-header">
    <div class="section-header-back">
        <a href="{{ route('dashboard.sosmed') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
    </div>
    <h1>Tambah Sosial Media Baru</h1>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Form Tambah Sosial Media</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.sosmed.store') }}" method="POST">
                        @csrf
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Nama Sosial Media</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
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
                                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url') }}" required>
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
                                <input type="text" name="icon" class="form-control @error('icon') is-invalid @enderror" value="{{ old('icon') }}" required>
                                @error('icon')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="form-text text-muted">Contoh: fab fa-facebook, fab fa-twitter, dll.</small>
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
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
                                <button type="submit" class="btn btn-primary">Simpan</button>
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
    });
</script>
@endpush

@extends('backend.layouts.app')

@section('title', 'Tambah Sosial Media')

@section('content')
<div class="section-header">
    <div class="section-header-back">
        <a href="{{ route('dashboard.sosmed') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
    </div>
    <h1>Tambah Sosial Media Baru</h1>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Form Tambah Sosial Media</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.sosmed.store') }}" method="POST">
                        @csrf
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Nama Sosial Media</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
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
                                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url') }}" required>
                                @error('url')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                                <small class="form-text text-muted">Contoh: https://facebook.com/gunacipta</small>
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Icon</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="icon" id="icon-select" class="form-control select2 @error('icon') is-invalid @enderror" required>
                                    <option value="">Pilih Icon</option>
                                    <optgroup label="Social Media">
                                        <option value="fab fa-facebook" {{ old('icon') == 'fab fa-facebook' ? 'selected' : '' }}>
                                            <i class="fab fa-facebook"></i> Facebook
                                        </option>
                                        <option value="fab fa-facebook-f" {{ old('icon') == 'fab fa-facebook-f' ? 'selected' : '' }}>
                                            <i class="fab fa-facebook-f"></i> Facebook (Alternate)
                                        </option>
                                        <option value="fab fa-instagram" {{ old('icon') == 'fab fa-instagram' ? 'selected' : '' }}>
                                            <i class="fab fa-instagram"></i> Instagram
                                        </option>
                                        <option value="fab fa-twitter" {{ old('icon') == 'fab fa-twitter' ? 'selected' : '' }}>
                                            <i class="fab fa-twitter"></i> Twitter
                                        </option>
                                        <option value="fab fa-x-twitter" {{ old('icon') == 'fab fa-x-twitter' ? 'selected' : '' }}>
                                            <i class="fab fa-x-twitter"></i> X (Twitter)
                                        </option>
                                        <option value="fab fa-youtube" {{ old('icon') == 'fab fa-youtube' ? 'selected' : '' }}>
                                            <i class="fab fa-youtube"></i> YouTube
                                        </option>
                                        <option value="fab fa-tiktok" {{ old('icon') == 'fab fa-tiktok' ? 'selected' : '' }}>
                                            <i class="fab fa-tiktok"></i> TikTok
                                        </option>
                                        <option value="fab fa-linkedin" {{ old('icon') == 'fab fa-linkedin' ? 'selected' : '' }}>
                                            <i class="fab fa-linkedin"></i> LinkedIn
                                        </option>
                                        <option value="fab fa-linkedin-in" {{ old('icon') == 'fab fa-linkedin-in' ? 'selected' : '' }}>
                                            <i class="fab fa-linkedin-in"></i> LinkedIn (Alternate)
                                        </option>
                                        <option value="fab fa-pinterest" {{ old('icon') == 'fab fa-pinterest' ? 'selected' : '' }}>
                                            <i class="fab fa-pinterest"></i> Pinterest
                                        </option>
                                        <option value="fab fa-snapchat" {{ old('icon') == 'fab fa-snapchat' ? 'selected' : '' }}>
                                            <i class="fab fa-snapchat"></i> Snapchat
                                        </option>
                                        <option value="fab fa-whatsapp" {{ old('icon') == 'fab fa-whatsapp' ? 'selected' : '' }}>
                                            <i class="fab fa-whatsapp"></i> WhatsApp
                                        </option>
                                        <option value="fab fa-telegram" {{ old('icon') == 'fab fa-telegram' ? 'selected' : '' }}>
                                            <i class="fab fa-telegram"></i> Telegram
                                        </option>
                                        <option value="fab fa-discord" {{ old('icon') == 'fab fa-discord' ? 'selected' : '' }}>
                                            <i class="fab fa-discord"></i> Discord
                                        </option>
                                        <option value="fab fa-threads" {{ old('icon') == 'fab fa-threads' ? 'selected' : '' }}>
                                            <i class="fab fa-threads"></i> Threads
                                        </option>
                                    </optgroup>
                                    <optgroup label="Messaging & Communication">
                                        <option value="fas fa-envelope" {{ old('icon') == 'fas fa-envelope' ? 'selected' : '' }}>
                                            <i class="fas fa-envelope"></i> Email
                                        </option>
                                        <option value="fas fa-phone" {{ old('icon') == 'fas fa-phone' ? 'selected' : '' }}>
                                            <i class="fas fa-phone"></i> Phone
                                        </option>
                                        <option value="fas fa-comment" {{ old('icon') == 'fas fa-comment' ? 'selected' : '' }}>
                                            <i class="fas fa-comment"></i> Comment
                                        </option>
                                    </optgroup>
                                </select>
                                @error('icon')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                                <div class="mt-3">
                                    <span>Preview Icon: </span>
                                    <i id="icon-preview" class="{{ old('icon') }}"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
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
                                <button type="submit" class="btn btn-primary">Simpan</button>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    .select2-container--default .select2-results__option {
        padding: 8px 12px;
    }
    .select2-container--default .select2-results__option i {
        margin-right: 8px;
        font-size: 16px;
    }
    #icon-preview {
        font-size: 24px;
        color: #6777ef;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function() {
        // Inisialisasi Select2 dengan template kustom
        $('.select2').select2({
            templateResult: formatIconOption,
            templateSelection: formatIconOption
        });
        
        // Update preview icon saat pilihan berubah
        $('#icon-select').on('change', function() {
            $('#icon-preview').attr('class', $(this).val());
        });
    });
    
    // Format opsi dengan icon
    function formatIconOption(option) {
        if (!option.id) {
            return option.text;
        }
        
        var $option = $(
            '<span><i class="' + option.value + '"></i> ' + option.text + '</span>'
        );
        
        return $option;
    }
</script>
@endpush
