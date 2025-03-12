@extends('backend.layouts.app')

@section('title', 'Manajemen Event')

@section('content')
<div class="section-header">
    <h1>Manajemen Event</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Event</h4>
            <div class="card-header-action">
                <a href="{{ route('dashboard.event.add') }}" class="btn btn-primary">Tambah Event Baru</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="eventTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $event->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->event_date)->format('d F Y') }}</td>
                            <td>{{ $event->location }}</td>
                            <td>
                                <span class="badge badge-{{ $event->status == 'upcoming' ? 'warning' : ($event->status == 'ongoing' ? 'success' : 'secondary') }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick="editEvent({{ $event->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('dashboard.event.delete', $event->id) }}" method="POST" class="d-inline">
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
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Event</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Event</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Tanggal Event</label>
                        <input type="datetime-local" name="event_date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Lokasi</label>
                        <input type="text" name="location" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Gambar Event</label>
                        <div>
                            <img id="currentImage" src="" alt="current" class="img-thumbnail mb-2" width="200">
                        </div>
                        <div class="custom-file">
                            <input type="file" name="image" class="custom-file-input" id="customFile">
                            <label class="custom-file-label" for="customFile">Pilih file</label>
                        </div>
                        <small class="form-text text-muted">Format: JPG, PNG, JPEG. Max: 2MB</small>
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script>
    $(document).ready(function() {
        $('#eventTable').DataTable();
        
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
    });

    function editEvent(id) {
        $.get(`/dashboard/event/${id}/edit`, function(event) {
            $('#editForm').attr('action', `/dashboard/event/${id}`);
            $('#editForm input[name="name"]').val(event.name);
            $('#editForm input[name="event_date"]').val(moment(event.event_date).format('YYYY-MM-DDTHH:mm'));
            $('#editForm input[name="location"]').val(event.location);
            $('#editForm textarea[name="description"]').val(event.description);
            $('#editForm select[name="status"]').val(event.status);
            if(event.image) {
                $('#currentImage').attr('src', `/${event.image}`);
            }
            $('#editModal').modal('show');
        });
    }
</script>
@endpush
