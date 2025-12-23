@extends('backend.layouts.app')

@section('title', 'PPDB - Data Pendaftar')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card welcome-card">
            <div class="card-body d-flex align-items-center justify-content-between flex-wrap">
                <div>
                    <h3 class="mb-1 font-weight-bold">
                        Welcome back, {{ Auth::user()->name }}
                    </h3>
                    <p class="mb-0 welcome-desc">
                        Kelola seluruh konten dan pantau aktivitas sistem
                        <strong>Guna Cipta</strong> secara terpusat dan efisien.
                    </p>
                </div>
                <div class="welcome-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Daftar Pendaftar PPDB</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Gelombang</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $index => $registration)
                <tr>
                    <td>{{ $index + $registrations->firstItem() }}</td>
                    <td>{{ $registration->user->name ?? $registration->nama_lengkap }}</td>
                    <td>{{ $registration->wave->nama_gelombang ?? '-' }}</td>
                    <td>{{ $registration->wave->setting->tahun_ajaran ?? '-' }}</td>
                    <td>
                        <span class="badge 
                        @if($registration->status == 'pending') bg-warning
                        @elseif($registration->status == 'verified') bg-success
                        @else bg-danger
                        @endif">
                            {{ strtoupper($registration->status) }}
                        </span>
                    </td>
                    <td>{{ $registration->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('ppdb.admin.show', $registration->id) }}" class="btn btn-primary btn-sm">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="mt-2">
            {{ $registrations->links() }}
        </div>
    </div>
</div>
@endsection
