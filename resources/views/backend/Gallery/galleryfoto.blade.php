@extends('backend.layouts.app')

@section('title', 'Manajemen Gallery Foto')

@section('content')
<div class="section-header">
    <h1>Manajemen Gallery Foto</h1>
</div>

<div class="section-body">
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
                        @foreach($galleries as $gallery)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <img src="{{ asset($gallery->image) }}" alt="thumbnail" class="img-thumbnail" width="100">
                            </td>
                            <td>{{ $gallery->title }}</td>
                            <td>{{ $gallery->category }}</td>
                            <td>
                                <span class="badge badge-{{ $gallery->is_active ? 'success' : 'danger' }}">
                                    {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editGallery({{ $gallery->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('dashboard.galleryfoto.delete', $gallery->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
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

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Gallery Foto</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Foto</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Foto Saat Ini</label>
                        <div>
                            <img id="currentImage" src="" alt="current" class="img-thumbnail" width="200">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Upload Foto Baru (Opsional)</label>
                        <div class="custom-file">
                            <input type="file" name="image" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Pilih file</label>
                        </div>
                        <small class="form-text text-muted">Format: JPG, PNG, JPEG. Max: 2MB</small>
                    </div>

                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category" class="form-control" required>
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
                        <select name="is_active" class="form-control" required>
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
@endpush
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
@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#galleryTable').DataTable();
        
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });

    function editGallery(id) {
        $.ajax({
            url: `/dashboard/galleryfoto/${id}/edit`,
            type: 'GET',
            success: function(gallery) {
                $('#editForm').attr('action', `/dashboard/galleryfoto/${id}`);
                $('#editForm input[name="title"]').val(gallery.title);
                $('#editForm select[name="category"]').val(gallery.category);
                $('#editForm textarea[name="description"]').val(gallery.description);
                $('#editForm input[name="order"]').val(gallery.order);
                $('#currentImage').attr('src', `/${gallery.image}`);
                $('#editModal').modal('show');
            },
            error: function(xhr) {
                console.log(xhr.responseText);
            }
        });
    }
</script>
@endpush

