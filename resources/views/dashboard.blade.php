@extends('backend.layouts.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Page Header --}}
    <div class="section-header">
        <h1>Dashboard</h1>
    </div>

    <div class="section-body">

        {{-- Welcome & Statistics Widget --}}
        @include('backend.partials.widget')

        {{-- Activity Log Table --}}
        <div class="row mt-4">
            <div class="col-12">

                <div class="card">
                    <div class="card-header">
                        <h4>Log Aktivitas Sistem</h4>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">

                            <table class="table table-striped" id="logTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Waktu</th>
                                        <th>User</th>
                                        <th>Aktivitas</th>
                                        <th>IP Address</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($logs as $index => $log)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                                            <td>{{ $log->user?->name ?? 'System' }}</td>
                                            <td>{{ $log->description }}</td>
                                            <td>{{ $log->ip_address }}</td>
                                            <td>
                                                <span class="badge badge-{{ $log->status_color }}">
                                                    {{ $log->activity_type }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Belum ada aktivitas
                                            </td>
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
@endsection

@push('styles')
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/modules/datatables/DataTables-1.10.16/css/dataTables.bootstrap4.min.css') }}">
@endpush

@push('scripts')
    {{-- DataTables JS --}}
    <script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#logTable').DataTable({
                order: [[1, 'desc']],
                pageLength: 10,
                language: {
                    search: "Pencarian:",
                    lengthMenu: "Tampilkan _MENU_ data per halaman",
                    zeroRecords: "Data tidak ditemukan",
                    info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                    infoEmpty: "Tidak ada data yang tersedia",
                    infoFiltered: "(difilter dari _MAX_ total data)"
                }
            });
        });
    </script>
@endpush
