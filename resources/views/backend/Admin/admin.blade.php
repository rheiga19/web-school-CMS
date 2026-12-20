@extends('backend.layouts.app')

@section('title', 'Manajemen Admin')

@section('content')
<div class="section-header">
    <h1>Manajemen Admin</h1>
</div>

<div class="section-body">
    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- Tabel Admin --}}
    <div class="card">
        <div class="card-header">
            <h4>Daftar Admin</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="adminTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $index => $admin)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                <span class="badge badge-{{ $admin->status === 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($admin->status) }}
                                </span>
                            </td>
                            <td>
                                {{-- Edit --}}
                                <button class="btn btn-warning btn-sm"
                                    data-toggle="modal"
                                    data-target="#editModal{{ $admin->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>

                                {{-- Delete --}}
                                @if(auth()->id() !== $admin->id)
                                    <form action="{{ route('admin.destroy', $admin) }}"
                                          method="POST"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus admin ini?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="badge badge-secondary">Akun Anda</span>
                                @endif

                                {{-- Change Password --}}
                                <button class="btn btn-info btn-sm"
                                    data-toggle="modal"
                                    data-target="#passwordModal{{ $admin->id }}">
                                    <i class="fas fa-key"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Tambah Admin --}}
    <div class="card">
        <div class="card-header">
            <h4>Tambah Admin Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control">
                            @foreach($roles as $r)
                                <option value="{{ $r->name }}">{{ $r->label ?? $r->name }}</option>
                            @endforeach
                        </select>
                    </div>

                <button class="btn btn-primary">Tambah Admin</button>
                <button type="reset" class="btn btn-danger">Reset</button>
            </form>
        </div>
    </div>

    {{-- Tambah Pengguna Biasa --}}
    <div class="card mt-4">
        <div class="card-header">
            <h4>Tambah Pengguna Biasa</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="role" value="user">
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="active">Aktif</option>
                        <option value="inactive">Tidak Aktif</option>
                    </select>
                </div>

                <button class="btn btn-primary">Tambah Pengguna</button>
                <button type="reset" class="btn btn-danger">Reset</button>
            </form>
        </div>
    </div>

</div>

{{-- MODAL EDIT & PASSWORD --}}
@foreach($admins as $admin)

{{-- Edit --}}
<div class="modal fade" id="editModal{{ $admin->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.update', $admin) }}">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5>Edit Admin</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama</label>
                    <input type="text" name="name" value="{{ $admin->name }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ $admin->email }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="active" {{ $admin->status === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $admin->status === 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        @foreach($roles as $r)
                            <option value="{{ $r->name }}" {{ $admin->role === $r->name ? 'selected' : '' }}>{{ $r->label ?? $r->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Password --}}
<div class="modal fade" id="passwordModal{{ $admin->id }}" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('admin.update-password', $admin) }}">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5>Ubah Password</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Password Baru</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button class="btn btn-primary">Ubah</button>
            </div>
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
    $(function () {
        $('#adminTable').DataTable();
    });
</script>
@endpush
