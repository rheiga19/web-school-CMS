@extends('layouts.app')

@section('title', 'Beranda - Yayasan Lembaga Guna Cipta')

@section('content')
<div class="home-page overflow-hidden">
    @include('frontend.partials.slider')

    @include('frontend.partials.about')
    @include('frontend.partials.jenjang')
    @include('frontend.partials.extracurriculars')
    @include('frontend.partials.blog')
    @include('frontend.partials.event')
    @include('frontend.partials.link')
</div>
@push('styles')
<style>
    .home-page section {
        scroll-margin-top: 72px;
    }

    @media (max-width: 639px) {
        .home-page .container {
            width: 100%;
        }
        .home-page [class*="text-5xl"] {
            line-height: 1.12;
        }
    }
</style>
@endpush
@endsection