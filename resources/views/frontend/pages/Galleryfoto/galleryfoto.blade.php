@extends('layouts.app')

@section('content')
<!-- Add Lightbox CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<div class="bg-slate-50 min-h-screen py-12">
    <!-- Header -->
    <div class="container mx-auto px-4 mb-12">
        <h1 class="text-4xl font-bold text-center text-slate-800 mb-4">Photo Gallery</h1>
        <p class="text-center text-slate-600 max-w-2xl mx-auto">Explore our collection of memorable moments and achievements</p>
    </div>

    <!-- Filter Buttons -->
    <div class="container mx-auto px-4 mb-8">
        <div class="flex flex-wrap justify-center gap-4">
            <button class="px-6 py-2 bg-white rounded-full shadow-sm hover:shadow-md transition text-slate-700 hover:bg-blue-600 hover:text-white">All</button>
            @foreach($gallery->pluck('category')->unique() as $category)
                <button class="px-6 py-2 bg-white rounded-full shadow-sm hover:shadow-md transition text-slate-700 hover:bg-blue-600 hover:text-white">
                    {{ $category }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Masonry Grid -->
    <div class="container mx-auto px-4">
        <div class="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4">
            @foreach($gallery as $item)
                <div class="break-inside-avoid">
                    <a href="{{ asset($item->image) }}" data-lightbox="gallery" data-title="{{ $item->title }} - {{ $item->description }}">
                        <img src="{{ asset($item->image) }}" 
                             alt="{{ $item->title }}" 
                             class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Add Lightbox JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<script>
    lightbox.option({
        'resizeDuration': 200,
        'wrapAround': true,
        'albumLabel': "Image %1 of %2"
    });
</script>
@endsection
