@extends('backend.layouts.app')

@section('title', 'Tambah Sosial Media')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/modules/select2/dist/css/select2.min.css') }}">
@endpush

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

                        {{-- Nama Sosial Media --}}
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Nama Sosial Media</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- URL --}}
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">URL</label>
                            <div class="col-sm-12 col-md-7">
                                <input type="url" name="url" class="form-control @error('url') is-invalid @enderror" value="{{ old('url') }}" required>
                                @error('url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                <small class="form-text text-muted">Contoh: https://facebook.com/nama_akun</small>
                            </div>
                        </div>

                        {{-- Icon Dropdown --}}
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Icon</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="icon" class="form-control select2 @error('icon') is-invalid @enderror" required>
                                    <option value="">Pilih Icon</option>
                                    <optgroup label="Social Media">
                                        <option value="fab fa-facebook" {{ old('icon') == 'fab fa-facebook' ? 'selected' : '' }}>Facebook</option>
                                        <option value="fab fa-instagram" {{ old('icon') == 'fab fa-instagram' ? 'selected' : '' }}>Instagram</option>
                                        <option value="fab fa-twitter" {{ old('icon') == 'fab fa-twitter' ? 'selected' : '' }}>Twitter</option>
                                        <option value="fab fa-x-twitter" {{ old('icon') == 'fab fa-x-twitter' ? 'selected' : '' }}>X (Twitter)</option>
                                        <option value="fab fa-youtube" {{ old('icon') == 'fab fa-youtube' ? 'selected' : '' }}>YouTube</option>
                                        <option value="fab fa-tiktok" {{ old('icon') == 'fab fa-tiktok' ? 'selected' : '' }}>TikTok</option>
                                        <option value="fab fa-linkedin" {{ old('icon') == 'fab fa-linkedin' ? 'selected' : '' }}>LinkedIn</option>
                                        <option value="fab fa-pinterest" {{ old('icon') == 'fab fa-pinterest' ? 'selected' : '' }}>Pinterest</option>
                                        <option value="fab fa-snapchat" {{ old('icon') == 'fab fa-snapchat' ? 'selected' : '' }}>Snapchat</option>
                                        <option value="fab fa-whatsapp" {{ old('icon') == 'fab fa-whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                        <option value="fab fa-telegram" {{ old('icon') == 'fab fa-telegram' ? 'selected' : '' }}>Telegram</option>
                                        <option value="fab fa-discord" {{ old('icon') == 'fab fa-discord' ? 'selected' : '' }}>Discord</option>
                                        <option value="fab fa-threads" {{ old('icon') == 'fab fa-threads' ? 'selected' : '' }}>Threads</option>
                                    </optgroup>
                                    <optgroup label="Lainnya">
                                        <option value="fas fa-envelope" {{ old('icon') == 'fas fa-envelope' ? 'selected' : '' }}>Email</option>
                                        <option value="fas fa-phone" {{ old('icon') == 'fas fa-phone' ? 'selected' : '' }}>Telepon</option>
                                    </optgroup>
                                </select>
                                @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Status --}}
                        <div class="form-group row mb-4">
                            <label class="col-form-label text-md-right col-12 col-md-3 col-lg-3">Status</label>
                            <div class="col-sm-12 col-md-7">
                                <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Tombol --}}
                        <div class="form-group row mb-4">
                            <div class="col-sm-12 col-md-7 offset-md-3">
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

@push('scripts')
    <script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.select2').select2({
                templateResult: formatIconOption,
                templateSelection: formatIconOption,
                width: '100%'
            });

            function formatIconOption(state) {
                if (!state.id) return state.text;
                return $('<span><i class="' + state.id + ' mr-2"></i>' + state.text + '</span>');
            }
        });
    </script>
@endpush
