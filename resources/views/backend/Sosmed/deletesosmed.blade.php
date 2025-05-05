@extends('backend.layouts.app')

@section('title', 'Hapus Sosial Media')

@section('content')
<div class="section-header">
    <div class="section-header-back">
        <a href="{{ route('dashboard.sosmed') }}" class="btn btn-icon"><i class="fas fa-arrow-left"></i></a>
    </div>
    <h1>Hapus Sosial Media</h1>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Konfirmasi Hapus Sosial Media</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-danger">
                        <p>Anda yakin ingin menghapus sosial media <strong>{{ $sosmed->name }}</strong>?</p>
                        <p>Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="200">Nama</th>
                                <td>{{ $sosmed->name }}</td>
                            </tr>
                            <tr>
                                <th>URL</th>
                                <td><a href="{{ $sosmed->url }}" target="_blank">{{ $sosmed->url }}</a></td>
                            </tr>
                            <tr>
                                <th>Icon</th>
                                <td><i class="{{ $sosmed->icon }}"></i> {{ $sosmed->icon }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge badge-{{ $sosmed->status == 'active' ? 'success' : 'danger' }}">
                                        {{ $sosmed->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                    
                    <form action="{{ route('dashboard.sosmed.delete', $sosmed->id) }}" method="POST" class="mt-4">
                        @csrf
                        @method('DELETE')
                        <div class="form-group">
                            <button type="submit" class="btn btn-danger">Hapus Sosial Media</button>
                            <a href="{{ route('dashboard.sosmed') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
