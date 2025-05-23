@extends('layouts.app')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<div class="bg-slate-50 min-h-screen py-12">
    <!-- Header -->
    <div class="container mx-auto px-4 mb-12">
        <div class="container mx-auto px-4 mb-12 animate-fade-in">
        <h1 class="text-4xl font-bold text-center text-slate-800 mb-4">Gallery</h1>
        <div class="w-20 h-1 bg-red-600 mx-auto mb-4"></div>
        <p class="text-center text-slate-600 max-w-2xl mx-auto">Capturing moments that tell our story</p>
    </div>
    </div>

    <!-- Grid Layout -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($gallery as $item)
                <div class="relative bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-xl transition-shadow duration-300">
                    <a href="{{ asset($item->image) }}" data-lightbox="gallery" data-title="{{ $item->title }}">
                        <div class="w-full">
                            <img src="{{ asset($item->image) }}" 
                                 alt="{{ $item->title }}" 
                                 class="w-full h-auto object-contain">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 hover:opacity-100 transition-all duration-300 flex items-end p-4">
                            <h3 class="text-white font-medium">{{ $item->title }}</h3>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script>
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true
    });
</script>
@endsection
