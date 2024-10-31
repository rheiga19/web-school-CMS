@extends('backend.layouts.app')

@section('title', 'Manajemen Video Gallery')

@section('content')
<!-- Main Content -->
<div class="section-header">
    <h1>Manajemen Video Gallery</h1>
</div>

<div class="section-body">
    <div class="card">
        <div class="card-header">
            <h4>Daftar Video</h4>
            <div class="card-header-action">
                <a href="{{route('dashboard.video.add')}}" class="btn btn-primary">Tambah Video Baru</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="videoTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Video</th>
                            <th>URL Video</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($videos as $index => $video)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $video->title }}</td>
                            <td>{{ $video->video_url }}</td>
                            <td>{{ $video->description }}</td>
                            <td><span class="badge badge-{{ $video->status == 'publish' ? 'success' : 'warning' }}">{{ $video->status }}</span></td>
                            <td>
                                <a href="{{ $video->video_url }}" class="btn btn-info btn-sm" target="_blank"><i class="fas fa-play"></i></a>
                                <button class="btn btn-warning btn-sm" onclick="editVideo({{ $video->id }})"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('dashboard.video.delete', $video->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')"><i class="fas fa-trash"></i></button>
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

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Video</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Judul Video</label>
                        <input type="text" name="title" id="edit_title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>URL Video</label>
                        <input type="text" name="video_url" id="edit_video_url" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi</label>
                        <textarea name="description" id="edit_description" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="publish">Publish</option>
                            <option value="private">Private</option>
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

@push('scripts')
<script>
function editVideo(id) {
    $.get(`/dashboard/video/${id}/edit`, function(data) {
        $('#editForm').attr('action', `/dashboard/video/${id}`);
        $('#edit_title').val(data.title);
        $('#edit_video_url').val(data.video_url);
        $('#edit_description').val(data.description);
        $('#edit_status').val(data.status);
        $('#editModal').modal('show');
    });
}
</script>
@endpush
