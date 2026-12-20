@extends('backend.layouts.app')

@section('title', 'Manajemen Role')

@section('content')
<div class="section-header">
    <h1>Manajemen Role</h1>
</div>

<div class="section-body">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="close" data-dismiss="alert">&times;</button></div>
    @endif

    <div class="card">
        <div class="card-header">
            <h4>Daftar Role</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="roleTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Label</th>
                            <th>Description</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $index => $role)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $role->name }}</td>
                            <td>{{ $role->label }}</td>
                            <td>{{ Str::limit($role->description, 60) }}</td>
                            <td>
                                <a href="{{ route('dashboard.roles.show', $role) }}" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{ $role->id }}"><i class="fas fa-edit"></i></button>
                                <form action="{{ route('dashboard.roles.destroy', $role) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus role ini?')"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $roles->links() }}
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header"><h4>Tambah Role Baru</h4></div>
        <div class="card-body">
            <form action="{{ route('dashboard.roles.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Nama (key)</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Label</label>
                    <input type="text" name="label" class="form-control">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="form-group">
                    <label>Permissions</label>
                    <div class="d-flex flex-wrap">
                        @foreach($availablePermissions as $key => $label)
                            <div class="form-check mr-3">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $key }}" id="perm_{{ $key }}">
                                <label class="form-check-label" for="perm_{{ $key }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <button type="reset" class="btn btn-danger">Reset</button>
            </form>
        </div>
    </div>

</div>

@foreach($roles as $role)
{{-- Edit Modal --}}
<div class="modal fade" id="editModal{{ $role->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('dashboard.roles.update', $role) }}">
            @csrf
            @method('PUT')
            <div class="modal-header"><h5>Edit Role</h5><button type="button" class="close" data-dismiss="modal">&times;</button></div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama (key)</label>
                    <input type="text" name="name" value="{{ $role->name }}" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Label</label>
                    <input type="text" name="label" value="{{ $role->label }}" class="form-control">
                </div>
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ $role->description }}</textarea>
                </div>
                <div class="form-group">
                    <label>Permissions</label>
                    <div class="d-flex flex-wrap">
                        @foreach($availablePermissions as $key => $label)
                            @php $checked = in_array($key, (array) $role->permissions); @endphp
                            <div class="form-check mr-3">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $key }}" id="perm_edit_{{ $role->id }}_{{ $key }}" {{ $checked ? 'checked' : '' }}>
                                <label class="form-check-label" for="perm_edit_{{ $role->id }}_{{ $key }}">{{ $label }}</label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Tutup</button><button class="btn btn-primary">Simpan</button></div>
        </form>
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
    $(function () { $('#roleTable').DataTable(); });
</script>
@endpush
