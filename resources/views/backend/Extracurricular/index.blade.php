@extends('backend.layouts.app')

@section('title', 'Ekstrakurikuler')

@section('content')
<div class="section-header">
    <h1>Ekstrakurikuler</h1>
</div>

<div class="section-body">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
            <h4 class="mb-2 mb-md-0">Daftar Kegiatan</h4>
            <a href="{{ route('dashboard.extracurriculars.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Tambah Ekstrakurikuler
            </a>
        </div>
        <div class="card-body">
            @if($extracurriculars->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Foto</th>
                                <th>Nama Kegiatan</th>
                                <th>Kategori</th>
                                <th>Urutan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($extracurriculars as $item)
                                <tr>
                                    <td>
                                        @if($item->image)
                                            <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" width="64" height="48" style="object-fit:cover;border-radius:8px">
                                        @else
                                            <span class="text-muted"><i class="fas fa-image"></i> -</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold">{{ $item->name }}</td>
                                    <td><span class="badge badge-light">{{ $item->category }}</span></td>
                                    <td>{{ $item->sort_order }}</td>
                                    <td>
                                        <span class="badge badge-{{ $item->is_active ? 'success' : 'secondary' }}">
                                            {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('dashboard.extracurriculars.edit', $item) }}" class="btn btn-warning btn-sm" aria-label="Edit {{ $item->name }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('dashboard.extracurriculars.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus ekstrakurikuler ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" aria-label="Hapus {{ $item->name }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="py-5 text-center">
                    <i class="fas fa-people-group fa-2x text-muted mb-3"></i>
                    <p class="mb-3">Belum ada data ekstrakurikuler.</p>
                    <a href="{{ route('dashboard.extracurriculars.create') }}" class="btn btn-primary">Tambah Kegiatan Pertama</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
