@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-slate-50 to-white min-h-screen">
    <!-- Hero Section -->
    <div class="container mx-auto px-4 py-16">
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-slate-800 mb-4">Latest Updates & News</h1>
            <p class="text-xl text-slate-600 max-w-2xl mx-auto">Stay informed with our latest news, events, and educational insights.</p>
        </div>

        <!-- Blog Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @if($blogs->count() > 0)
                @foreach($blogs as $blog)
                    <article class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 overflow-hidden group">
                        <div class="relative">
                            @if($blog->image)
                                <div class="aspect-w-16 aspect-h-9 overflow-hidden">
                                    <img src="{{ asset($blog->image) }}" 
                                         alt="{{ $blog->title }}" 
                                         class="w-full h-[250px] object-cover group-hover:scale-105 transition-transform duration-500">
                                </div>
                            @endif
                            <div class="absolute top-4 right-4">
                                <span class="bg-red-600 text-white text-sm font-medium px-4 py-2 rounded-full">
                                    {{ $blog->category }}
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center gap-4 mb-4 text-sm text-slate-600">
                                <span class="flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $blog->created_at->format('M d, Y') }}
                                </span>
                            </div>
                            <h2 class="text-xl font-bold text-slate-800 mb-4 group-hover:text-red-600 transition-colors">
                                {{ $blog->title }}
                            </h2>
                            <p class="text-slate-600 leading-relaxed mb-6 line-clamp-3">
                                {{ Str::limit(strip_tags($blog->content), 150) }}
                            </p>
                            <a href="{{ route('blog.show', $blog->slug) }}" 
                               class="inline-flex items-center gap-2 text-white bg-red-600 hover:bg-red-700 px-6 py-3 rounded-full font-semibold transition-colors">
                                Read More 
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="col-span-full text-center py-20 bg-white rounded-2xl shadow-sm">
                    <svg class="w-20 h-20 text-slate-300 mx-auto mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                    <h2 class="text-4xl font-bold text-slate-800 mb-4">Coming Soon</h2>
                    <p class="text-xl text-slate-600">Our blog content will be available shortly.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
