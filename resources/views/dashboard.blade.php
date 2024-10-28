@extends('backend.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="section-header">
    <h1>Dashboard</h1>
</div>

<div class="section-body">
    <!-- Widget Statistics -->
    @include('backend.partials.widget')

    <!-- Recent Activities Table -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Aktivitas Terbaru</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Aktivitas</th>
                                    <th>Pengguna</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Menambahkan Blog Baru</td>
                                    <td>Admin</td>
                                    <td>2024-01-20</td>
                                    <td><span class="badge badge-success">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Update Event</td>
                                    <td>Editor</td>
                                    <td>2024-01-19</td>
                                    <td><span class="badge badge-info">Diproses</span></td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Upload Gallery Foto</td>
                                    <td>Admin</td>
                                    <td>2024-01-18</td>
                                    <td><span class="badge badge-success">Selesai</span></td>
                                </tr>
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
<link rel="stylesheet" href="{{ asset('assets/modules/datatables/datatables.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/modules/datatables/datatables.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('.table').DataTable();
    });
</script>
@endpush
