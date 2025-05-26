@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <div class="container mx-auto px-4 mb-12">
        <h1 class="text-4xl font-bold text-center text-slate-800 mb-4">Video Gallery</h1>
        <p class="text-center text-slate-600 max-w-2xl mx-auto">Explore our latest videos and activities</p>
    </div>

    <div class="container mx-auto px-4">
        @if(isset($error))
            <div class="text-center text-red-500 mb-8">{{ $error }}</div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {{-- Video dari Database --}}
            @if(isset($databaseVideos) && count($databaseVideos) > 0)
                @foreach($databaseVideos as $video)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                    <div class="responsive-video">
                        {!! $video->video_url !!}
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-slate-800 mb-2">{{ $video->title }}</h3>
                        <p class="text-slate-600 text-sm">{{ \Illuminate\Support\Str::limit($video->description ?? '', 100) }}</p>
                        <div class="mt-4 text-sm text-slate-500">
                            Published: {{ $video->created_at->format('M d, Y') }}
                        </div>
                    </div>
                </div>
                @endforeach
            @endif

            {{-- Video dari YouTube API --}}
            @if(isset($youtubeVideos) && count($youtubeVideos) > 0)
                @foreach($youtubeVideos as $video)
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                    <div class="aspect-video">
                        <iframe class="w-full h-full" 
                            src="https://www.youtube.com/embed/{{ $video['id']['videoId'] }}" 
                            title="{{ $video['snippet']['title'] }}"
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="p-6">
                        <h3 class="font-bold text-lg text-slate-800 mb-2">{{ $video['snippet']['title'] }}</h3>
                        <p class="text-slate-600 text-sm">{{ \Illuminate\Support\Str::limit($video['snippet']['description'], 100) }}</p>
                        <div class="mt-4 text-sm text-slate-500">
                            Published: {{ \Carbon\Carbon::parse($video['snippet']['publishedAt'])->format('M d, Y') }}
                        </div>
                    </div>
                </div>
                @endforeach
            @endif

            {{-- Jika tidak ada video sama sekali --}}
            @if((!isset($databaseVideos) || count($databaseVideos) == 0) && (!isset($youtubeVideos) || count($youtubeVideos) == 0))
                <div class="col-span-full text-center text-slate-500 py-12">
                    <p class="text-lg">No videos available at the moment.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.responsive-video {
    position: relative;
    padding-bottom: 56.25%; /* 16:9 aspect ratio */
    height: 0;
    overflow: hidden;
}

.responsive-video iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border: 0;
}
</style>
@endsection
