@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4 mb-12">
        <h1 class="text-4xl font-bold text-center text-slate-800 mb-4">Video Gallery</h1>
        <p class="text-center text-slate-600 max-w-2xl mx-auto">Explore our latest videos and activities</p>
    </div>

    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if($videos && count($videos) > 0)
                @foreach($videos as $video)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                    <div class="aspect-video">
                        <iframe class="w-full h-full" 
                            src="{{ $video->embed_url }}" 
                            title="{{ $video->title }}"
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-slate-800 mb-2">{{ $video->title }}</h3>
                        <p class="text-slate-600 text-sm">{{ \Illuminate\Support\Str::limit($video->description ?? '', 100) }}</p>
                        <div class="mt-4 text-sm text-slate-500">
                            Published: {{ $video->created_at->format('M d, Y') }}
                        </div>
                        <div class="mt-2">
                            <a href="{{ $video->watch_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Watch on YouTube →
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="col-span-full text-center text-slate-500 py-12">
                    <div class="max-w-md mx-auto">
                        <svg class="mx-auto h-16 w-16 text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <h3 class="text-xl font-medium text-gray-700 mb-2">No Videos Available</h3>
                        <p class="text-gray-500">Videos will appear here once they are published.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
