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
                            <td><span class="badge badge-{{ $blog->status == 'published' ? 'success' : 'warning' }}">{{ $blog->status }}</span></td>
                            <td>
                                @if($blog->image)
                                    <img src="{{ asset($blog->image) }}" alt="Blog Image" width="50" height="50" style="object-fit: cover; border-radius: 5px;">
                                @else
                                    <span class="text-muted">No image</span>
                                @endif
                            </td>
                            <td>{{ $blog->created_at->format('d M Y') }}</td>
                            <td>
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
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $blog->id }}" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Blog</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('dashboard.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Judul</label>
                                                <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Slug</label>
                                                <input type="text" name="slug" class="form-control" value="{{ $blog->slug }}" required>
                                            </div>

                                            <div class="form-group">
                                                <label>Konten</label>
                                                <textarea name="content" class="summernote">{{ $blog->content }}</textarea>
                                            </div>

                                            <div class="form-group">
                                                <label>Kategori</label>
                                                <select name="category" class="form-control" required>
                                                    <option value="berita" {{ old('category') == 'berita' ? 'selected' : '' }}>Berita</option>
                                    <option value="artikel" {{ old('category') == 'artikel' ? 'selected' : '' }}>Artikel</option>
                                    <option value="pengumuman" {{ old('category') == 'pengumuman' ? 'selected' : '' }}>Pengumuman</option>
                                    <option value="prestasi" {{ old('category') == 'prestasi' ? 'selected' : '' }}>Prestasi</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" class="form-control" required>
                                                    <option value="draft" {{ $blog->status == 'draft' ? 'selected' : '' }}>Draft</option>
                                                    <option value="published" {{ $blog->status == 'published' ? 'selected' : '' }}>Published</option>
                                                </select>
                                            </div>

                                            <div class="form-group">
                                                <label>Gambar</label>
                                                <input type="file" name="image" class="form-control" accept="image/*">
                                                @if($blog->image)
                                                    <div class="mt-2">
                                                        <img src="{{ asset($blog->image) }}" alt="Current Image" style="max-height: 100px">
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
@push('styles')
<style>
    .modal-backdrop {
        display: none !important;
    }
    
    .modal {
        background: rgba(0, 0, 0, 0.5);
    }
</style>
@endpush
@push('styles')
<link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/modules/summernote/summernote-bs4.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/summernote/summernote-bs4.js') }}"></script>
<script>
$(document).ready(function() {
    $('#blogTable').DataTable();
    
    // Initialize Summernote for edit modal
    $('.summernote').summernote({
        height: 300,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture']],
            ['view', ['fullscreen', 'help']]
        ]
    });

    // Fix modal backdrop issue
    $(document).ready(function(){
        $('.modal-backdrop').remove();

        $('.modal').on('hide.bs.modal', function () {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        });
    });
    });

    // Auto generate slug from title
    $('input[name="title"]').on('keyup', function() {
        let title = $(this).val();
        let slug = title.toLowerCase()
                       .replace(/[^\w ]+/g, '')
                       .replace(/ +/g, '-');
        $(this).closest('form').find('input[name="slug"]').val(slug);
    });

    // Reinitialize Summernote when modal opens
    $('.modal').on('shown.bs.modal', function() {
        $(this).find('.summernote').summernote('destroy');
        $(this).find('.summernote').summernote({
            height: 300,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'underline', 'clear']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture']],
                ['view', ['fullscreen', 'help']]
            ]
        });
    });
});
</script>
@endpush

