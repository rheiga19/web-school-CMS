@extends('backend.layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="section-header">
    <h1>Manajemen Pengguna</h1>
</div>

<div class="section-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-header"><h4>Daftar Pengguna</h4></div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped" id="usersTable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $i => $user)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role ?? 'user' }}</td>
                            <td><span class="badge badge-{{ $user->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($user->status ?? 'active') }}</span></td>
                            <td>
                                <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('dashboard.users.destroy', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus pengguna?')">Hapus</button>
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

@push('scripts')
<script>
    $(function(){ $('#usersTable').DataTable(); });
</script>
@endpush

@endsection
