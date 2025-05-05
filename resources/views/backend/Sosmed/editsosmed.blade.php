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
                                    <td>
                                        <a href="{{ $sosmed->url }}" target="_blank">
                                            {{ $sosmed->url }}
                                        </a>
                                    </td>
                                    <td>
                                        <i class="{{ $sosmed->icon }}"></i> {{ $sosmed->icon }}
                                    </td>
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
                                <option value="fab fa-facebook">
                                    <i class="fab fa-facebook"></i> Facebook
                                </option>
                                <option value="fab fa-facebook-f">
                                    <i class="fab fa-facebook-f"></i> Facebook (Alternate)
                                </option>
                                <option value="fab fa-instagram">
                                    <i class="fab fa-instagram"></i> Instagram
                                </option>
                                <option value="fab fa-twitter">
                                    <i class="fab fa-twitter"></i> Twitter
                                </option>
                                <option value="fab fa-x-twitter">
                                    <i class="fab fa-x-twitter"></i> X (Twitter)
                                </option>
                                <option value="fab fa-youtube">
                                    <i class="fab fa-youtube"></i> YouTube
                                </option>
                                <option value="fab fa-tiktok">
                                    <i class="fab fa-tiktok"></i> TikTok
                                </option>
                                <option value="fab fa-linkedin">
                                    <i class="fab fa-linkedin"></i> LinkedIn
                                </option>
                                <option value="fab fa-linkedin-in">
                                    <i class="fab fa-linkedin-in"></i> LinkedIn (Alternate)
                                </option>
                                <option value="fab fa-pinterest">
                                    <i class="fab fa-pinterest"></i> Pinterest
                                </option>
                                <option value="fab fa-snapchat">
                                    <i class="fab fa-snapchat"></i> Snapchat
                                </option>
                                <option value="fab fa-whatsapp">
                                    <i class="fab fa-whatsapp"></i> WhatsApp
                                </option>
                                <option value="fab fa-telegram">
                                    <i class="fab fa-telegram"></i> Telegram
                                </option>
                                <option value="fab fa-discord">
                                    <i class="fab fa-discord"></i> Discord
                                </option>
                                <option value="fab fa-threads">
                                    <i class="fab fa-threads"></i> Threads
                                </option>
                            </optgroup>
                            <optgroup label="Messaging & Communication">
                                <option value="fas fa-envelope">
                                    <i class="fas fa-envelope"></i> Email
                                </option>
                                <option value="fas fa-phone">
                                    <i class="fas fa-phone"></i> Phone
                                </option>
                                <option value="fas fa-comment">
                                    <i class="fas fa-comment"></i> Comment
                                </option>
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
<link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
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
    .select2-container {
        width: 100% !important;
    }
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script src="{{ asset('assets/modules/select2/dist/js/select2.full.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#sosmedTable').DataTable({
            responsive: true,
            language: {
                search: "Pencarian:",
                lengthMenu: "Tampilkan _MENU_ data per halaman",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                infoEmpty: "Tidak ada data yang tersedia",
                infoFiltered: "(difilter dari _MAX_ total data)"
            }
        });

        // Inisialisasi Select2 dengan template kustom
        $('.select2').select2({
            dropdownParent: $('#editModal'),
            templateResult: formatIconOption,
            templateSelection: formatIconOption
        });
        
        // Update preview icon saat pilihan berubah
        $('#edit_icon').on('change', function() {
            $('#icon-preview').attr('class', $(this).val());
        });

        // Edit Modal
        $('#editModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var name = button.data('name');
            var url = button.data('url');
            var icon = button.data('icon');
            var status = button.data('status');
            
            var modal = $(this);
            modal.find('#edit_name').val(name);
            modal.find('#edit_url').val(url);
            
            // Set nilai dropdown icon
            var iconSelect = modal.find('#edit_icon');
            iconSelect.val(icon).trigger('change');
            
            // Update preview icon
            $('#icon-preview').attr('class', icon);
            
            modal.find('#edit_status').val(status);
            
            $('#editForm').attr('action', '/dashboard/sosmed/' + id);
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
