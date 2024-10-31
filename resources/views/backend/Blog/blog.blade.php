@extends('backend.layouts.app')

@section('title', 'Manajemen Blog')

@section('content')
<div class="section-header">
    <h1>Manajemen Blog</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Blog</h4>
            <div class="card-header-action">
                <a href="{{ route('dashboard.blog.add') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Blog
                </a>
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
                            <th>Gambar</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->category }}</td>
                            <td>
                                <span class="badge badge-{{ $blog->status === 'published' ? 'success' : 'warning' }}">
                                    {{ $blog->status }}
                                </span>
                            </td>
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset($blog->image) }}" alt="Blog Image" width="50">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $blog->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="#" class="btn btn-info btn-sm" data-toggle="modal" data-target="#viewModal{{ $blog->id }}">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="#" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $blog->id }}">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('dashboard.blog.delete', $blog->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah anda yakin ingin menghapus blog ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@foreach($blogs as $blog)
<!-- View Modal -->
<div class="modal fade" id="viewModal{{ $blog->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Blog</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12">
                        <img src="{{ asset($blog->image) }}" alt="Blog Image" class="img-fluid mb-3">
                        <h3>{{ $blog->title }}</h3>
                        <p class="text-muted">
                            Kategori: {{ $blog->category }} | 
                            Status: {{ $blog->status }} | 
                            Tanggal: {{ $blog->created_at->format('d M Y') }}
                        </p>
                        <div class="content">
                            {!! $blog->content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#blogTable').DataTable();
    });
</script>
@endpush
