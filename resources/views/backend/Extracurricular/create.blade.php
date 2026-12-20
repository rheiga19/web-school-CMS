@extends('backend.layouts.app')

@section('title', 'Tambah Ekstrakurikuler')

@section('content')
<div class="section-header">
    <h1>Tambah Ekstrakurikuler</h1>
</div>

<div class="section-body">
    @include('backend.Extracurricular.form', ['extracurricular' => null])
</div>
@endsection
