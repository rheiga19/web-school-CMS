@extends('backend.layouts.app')

@section('title', 'Kelola Sosial Media')

@section('content')
<div class="section-header">
    <h1>Kelola Sosial Media</h1>
</div>

<div class="section-body">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Daftar Sosial Media</h4>
                    <div>
                        <a href="{{ route('dashboard.sosmed.add') }}" class="btn btn-primary">Tambah Sosial Media</a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible show fade">
                        <div class="alert-body">
                            <button class="close" data-dismiss="alert">
                                <span>×</span>
                            </button>
                            {{ session('success') }}
                        </div>
                    </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped" id="sosmedTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>URL</th>
                                    <th>Icon</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sosmeds as $index => $sosmed)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $sosmed->name }}</td>
                                    <td><a href="{{ $sosmed->url }}" target="_blank">{{ $sosmed->url }}</a></td>
                                    <td><i class="{{ $sosmed->icon }}"></i> {{ $sosmed->icon }}</td>
                                    <td>
                                        <span class="badge badge-{{ $sosmed->status == 'active' ? 'success' : 'danger' }}">
                                            {{ $sosmed->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-info" 
                                                data-toggle="modal" 
                                                data-target="#editModal"
                                                data-id="{{ $sosmed->id }}"
                                                data-name="{{ $sosmed->name }}"
                                                data-url="{{ $sosmed->url }}"
                                                data-icon="{{ $sosmed->icon }}"
                                                data-status="{{ $sosmed->status }}">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <form action="{{ route('dashboard.sosmed.delete', $sosmed->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus sosial media ini?')">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Belum ada data sosial media</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Sosial Media</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="form-group">
                        <label>Nama Sosial Media</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>URL</label>
                        <input type="url" name="url" id="edit_url" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Icon</label>
                        <select name="icon" id="edit_icon" class="form-control select2" required>
                            <option value="">Pilih Icon</option>
                            <optgroup label="Social Media">
                                <option value="fab fa-facebook">Facebook</option>
                                <option value="fab fa-facebook-f">Facebook (Alternate)</option>
                                <option value="fab fa-instagram">Instagram</option>
                                <option value="fab fa-twitter">Twitter</option>
                                <option value="fab fa-x-twitter">X (Twitter)</option>
                                <option value="fab fa-youtube">YouTube</option>
                                <option value="fab fa-tiktok">TikTok</option>
                                <option value="fab fa-linkedin">LinkedIn</option>
                                <option value="fab fa-linkedin-in">LinkedIn (Alternate)</option>
                                <option value="fab fa-pinterest">Pinterest</option>
                                <option value="fab fa-snapchat">Snapchat</option>
                                <option value="fab fa-whatsapp">WhatsApp</option>
                                <option value="fab fa-telegram">Telegram</option>
                                <option value="fab fa-discord">Discord</option>
                                <option value="fab fa-threads">Threads</option>
                            </optgroup>
                            <optgroup label="Messaging & Communication">
                                <option value="fas fa-envelope">Email</option>
                                <option value="fas fa-phone">Phone</option>
                                <option value="fas fa-comment">Comment</option>
                            </optgroup>
                        </select>
                        <div class="mt-3">
                            <span>Preview Icon: </span>
                            <i id="icon-preview" class=""></i>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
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
<link rel="stylesheet" href="{{ asset('assets/modules/select2/dist/css/select2.min.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    #icon-preview {
        font-size: 24px;
        color: #6777ef;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#sosmedTable').DataTable();

        $('.select2').select2({
            dropdownParent: $('#editModal')
        });

        $('#edit_icon').on('change', function() {
            $('#icon-preview').attr('class', $(this).val());
        });

        $('#editModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var name = button.data('name');
            var url = button.data('url');
            var icon = button.data('icon');
            var status = button.data('status');

            var modal = $(this);
            modal.find('#editForm').attr('action', '/dashboard/sosmed/update/' + id); // pastikan route ini sesuai
            modal.find('#edit_name').val(name);
            modal.find('#edit_url').val(url);
            modal.find('#edit_status').val(status);
            modal.find('#edit_icon').val(icon).trigger('change');
            $('#icon-preview').attr('class', icon);
        });
    });
</script>
@endpush
