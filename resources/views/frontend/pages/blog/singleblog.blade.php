@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-b from-slate-50 to-white py-16">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <article class="max-w-4xl mx-auto">
             <!-- Featured Image -->
             @if($blog->image)
            <div class="relative rounded-2xl overflow-hidden mb-8 animate-slide-up">
                <img src="{{ asset($blog->image) }}" 
                     alt="{{ $blog->title }}" 
                     class="w-full h-[500px] object-cover">
            </div>
            @endif
            
            <!-- Category & Date -->
            <div class="flex items-center gap-4 mb-8 animate-fade-in">
                <span class="bg-red-600 text-white px-4 py-2 rounded-full font-medium">
                    {{ $blog->category }}
                </span>
                <time class="flex items-center gap-2 text-slate-600">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ $blog->created_at->format('M d, Y') }}
                </time>
            </div>

            <!-- Title -->
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 mb-8 leading-tight animate-fade-in">
                {{ $blog->title }}
            </h1>

            <!-- Content -->
            <div class="prose prose-lg md:prose-xl max-w-none animate-fade-in">
                <div class="prose-headings:text-slate-900 prose-a:text-red-600 prose-a:no-underline hover:prose-a:text-red-700">
                    {!! $blog->content !!}
                </div>
            </div>

            <!-- Share Section -->
            <div class="mt-12 pt-8 border-t border-slate-200">
                <div class="flex items-center justify-between">
                    <a href="{{ route('blog') }}" 
                       class="inline-flex items-center gap-2 text-slate-600 hover:text-red-600 transition-colors duration-300 group">
                        <svg class="w-5 h-5 transform group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/>
                        </svg>
                        Back to Blog
                    </a>
                    <div class="flex gap-4">
                        <a href="#" class="text-slate-400 hover:text-red-600 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.77 7.46H14.5v-1.9c0-.9.6-1.1 1-1.1h3V.5h-4.33C10.24.5 9.5 3.44 9.5 5.32v2.15h-3v4h3v12h5v-12h3.85l.42-4z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-red-600 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-slate-400 hover:text-red-600 transition-colors duration-300">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 11.7c0 6.45-5.27 11.68-11.78 11.68-2.07 0-4-.53-5.7-1.45L0 24l2.13-6.27a11.57 11.57 0 01-1.7-6.04C.44 5.23 5.72 0 12.23 0 18.72 0 24 5.23 24 11.7M12.22 1.85c-5.46 0-9.9 4.41-9.9 9.83 0 2.15.7 4.14 1.88 5.76L2.96 21l3.8-1.2a9.9 9.9 0 005.46 1.62c5.46 0 9.9-4.4 9.9-9.83a9.88 9.88 0 00-9.9-9.83z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </article>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes slide-up {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    animation: fade-in 0.8s ease-out forwards;
}

.animate-slide-up {
    animation: slide-up 0.8s ease-out forwards;
    animation-delay: 0.2s;
    opacity: 0;
}
</style>
@endsection
