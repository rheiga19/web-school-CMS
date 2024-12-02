@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-slate-50 to-white py-20">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <article class="max-w-4xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden">
            @if($blog->image)
                <div class="relative h-[400px] md:h-[500px]">
                    <img src="{{ asset($blog->image) }}" 
                         alt="{{ $blog->title }}" 
                         class="w-full h-full object-cover">
                    <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/50 to-transparent h-32"></div>
                </div>
            @endif
            
            <div class="p-6 md:p-10">
                <div class="flex flex-wrap items-center gap-4 mb-8">
                    <span class="bg-red-600 text-white text-sm font-semibold px-4 py-2 rounded-full">
                        {{ $blog->category }}
                    </span>
                    <time class="text-slate-500 text-sm font-medium">
                        {{ $blog->created_at->format('M d, Y') }}
                    </time>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold text-slate-900 mb-8 leading-tight">
                    {{ $blog->title }}
                </h1>

                <div class="prose prose-lg md:prose-xl max-w-none text-slate-700 prose-headings:text-slate-900 prose-a:text-red-600">
                    {!! $blog->content !!}
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
