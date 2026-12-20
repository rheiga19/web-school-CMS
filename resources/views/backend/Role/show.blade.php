@extends('backend.layouts.app')

@section('title', 'Detail Role')

@section('content')
<div class="section-header"><h1>Detail Role</h1></div>
<div class="section-body">
    <div class="card">
        <div class="card-body">
            <p><strong>Name:</strong> {{ $role->name }}</p>
            <p><strong>Label:</strong> {{ $role->label }}</p>
            <p><strong>Description:</strong><br>{{ $role->description }}</p>
            <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
