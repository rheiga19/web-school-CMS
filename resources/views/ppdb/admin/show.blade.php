@extends('backend.layouts.app')

@section('title', 'Detail PPDB')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5>Detail Pendaftar</h5>
        <a href="{{ route('ppdb.admin.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <h6>Informasi Pribadi</h6>
        <table class="table table-bordered">
            <tr>
                <th>Nama Lengkap</th>
                <td>{{ $ppdb->nama_lengkap }}</td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>{{ $ppdb->jenis_kelamin }}</td>
            </tr>
            <tr>
                <th>Tempat / Tanggal Lahir</th>
                <td>{{ $ppdb->tempat_lahir }}, {{ $ppdb->tanggal_lahir->format('d M Y') }}</td>
            </tr>
            <tr>
                <th>Agama</th>
                <td>{{ $ppdb->agama }}</td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>{{ $ppdb->alamat }}</td>
            </tr>
            <tr>
                <th>Asal Sekolah</th>
                <td>{{ $ppdb->asal_sekolah }}</td>
            </tr>
            <tr>
                <th>Jurusan Pilihan</th>
                <td>{{ $ppdb->pilihan_jurusan }}</td>
            </tr>
        </table>

        <h6>Dokumen</h6>
        <table class="table table-bordered">
            <tr>
                <th>KK</th>
                <td><a href="{{ asset($ppdb->document->kk ?? '#') }}" target="_blank">Lihat</a></td>
            </tr>
            <tr>
                <th>Akta</th>
                <td><a href="{{ asset($ppdb->document->akta ?? '#') }}" target="_blank">Lihat</a></td>
            </tr>
            <tr>
                <th>Ijazah</th>
                <td><a href="{{ asset($ppdb->document->ijazah ?? '#') }}" target="_blank">Lihat</a></td>
            </tr>
            <tr>
                <th>Foto</th>
                <td><a href="{{ asset($ppdb->document->foto ?? '#') }}" target="_blank">Lihat</a></td>
            </tr>
        </table>

        <h6>Status</h6>
        <form action="{{ route('ppdb.admin.verify', $ppdb->id) }}" method="POST" class="d-inline">
            @csrf
            <div class="mb-3">
                <label>Catatan Admin (opsional)</label>
                <textarea name="catatan_admin" class="form-control" rows="2">{{ $ppdb->catatan_admin }}</textarea>
            </div>
            <button type="submit" class="btn btn-success">Verifikasi</button>
        </form>

        <form action="{{ route('ppdb.admin.reject', $ppdb->id) }}" method="POST" class="d-inline">
            @csrf
            <div class="mb-3 d-none">
                <textarea name="catatan_admin" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-danger">Tolak</button>
        </form>
    </div>
</div>
@endsection
