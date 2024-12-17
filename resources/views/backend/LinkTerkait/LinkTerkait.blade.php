@extends('backend.layouts.app')

@section('title', 'Manajemen Link Terkait')

@section('content')
<div class="section-header">
    <h1>Manajemen Link Terkait</h1>
</div>

<div class="section-body">
    <!-- Form Tambah Link -->
    <div class="card">
        <div class="card-header">
            <h4>Tambah Link Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.linkterkait.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Link</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>URL</label>
                            <input type="url" name="url" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Logo/Image</label>
                            <div class="custom-file">
                                <input type="file" name="image" class="custom-file-input" id="customFile" accept="image/*">
                                <label class="custom-file-label" for="customFile">Pilih file</label>
                            </div>
                            <small class="form-text text-muted">Format: JPG, PNG. Max: 2MB</small>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Non Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Simpan Link</button>
                    <button type="reset" class="btn btn-danger">Reset</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Link Terkait -->
    <div class="card">
        <div class="card-header">
            <h4>Daftar Link Terkait</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="linkTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Nama</th>
                            <th>URL</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($links as $index => $link)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($link->image)
                                    <img src="{{ asset($link->image) }}" alt="Logo" class="img-thumbnail" width="50">
                                @else
                                    <img src="{{ asset('assets/img/placeholder.jpg') }}" alt="Logo" class="img-thumbnail" width="50">
                                @endif
                            </td>
                            <td>{{ $link->nama }}</td>
                            <td>{{ $link->url }}</td>
                            <td>{{ $link->deskripsi }}</td>
                            <td>
                                <span class="badge badge-{{ $link->status === 'aktif' ? 'success' : 'danger' }}">
                                    {{ $link->status }}
                                </span>
                            </td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $link->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('dashboard.linkterkait.delete', $link->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $link->id }}" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editModalLabel">Edit Link Terkait</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <form action="{{ route('dashboard.linkterkait.update', $link->id) }}" method="POST" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="form-group">
                                                <label>Nama Link</label>
                                                <input type="text" name="nama" class="form-control" value="{{ $link->nama }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>URL</label>
                                                <input type="url" name="url" class="form-control" value="{{ $link->url }}" required>
                                            </div>
                                            <div class="form-group">
                                                <label>Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control">{{ $link->deskripsi }}</textarea>
                                            </div>
                                            <div class="form-group">
                                                <label>Image</label>
                                                <div class="custom-file">
                                                    <input type="file" name="image" class="custom-file-input" id="editImage{{ $link->id }}">
                                                    <label class="custom-file-label" for="editImage{{ $link->id }}">Pilih file</label>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label>Status</label>
                                                <select name="status" class="form-control" required>
                                                    <option value="aktif" {{ $link->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                    <option value="nonaktif" {{ $link->status === 'nonaktif' ? 'selected' : '' }}>Non Aktif</option>
                                                </select>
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
@endpush
@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script>
   $(document).ready(function() {
    $('#linkTable').DataTable();
    
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    // Add this code to handle modal backdrop
    $('.modal').on('hidden.bs.modal', function () {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
    });
});

</script>
@endpush
