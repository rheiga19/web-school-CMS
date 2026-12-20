@extends('backend.layouts.app')

@section('title', 'Edit Ekstrakurikuler')

@section('content')
<div class="section-header">
    <h1>Edit Ekstrakurikuler</h1>
</div>

<div class="section-body">
    @include('backend.Extracurricular.form', ['extracurricular' => $extracurricular])
</div>
@endsection
