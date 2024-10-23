@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <!-- Header -->
    <div class="container mx-auto px-4 mb-12">
        <h1 class="text-4xl font-bold text-center text-slate-800 mb-4">Video Gallery</h1>
        <p class="text-center text-slate-600 max-w-2xl mx-auto">Explore our collection of educational videos and school activities</p>
    </div>

    <!-- Video Grid -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Video Card 1 -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                <div class="aspect-video">
                    <iframe class="w-full h-full" 
                        src="https://www.youtube.com/embed/your-video-id-1" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-lg text-slate-800 mb-2">School Event 2024</h3>
                    <p class="text-slate-600 text-sm">Description of the video goes here. This could be about a school event or activity.</p>
                </div>
            </div>

            <!-- Video Card 2 -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                <div class="aspect-video">
                    <iframe class="w-full h-full" 
                        src="https://www.youtube.com/embed/your-video-id-2" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-lg text-slate-800 mb-2">Student Activities</h3>
                    <p class="text-slate-600 text-sm">Showcase of various student activities and achievements.</p>
                </div>
            </div>

            <!-- Video Card 3 -->
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 overflow-hidden">
                <div class="aspect-video">
                    <iframe class="w-full h-full" 
                        src="https://www.youtube.com/embed/your-video-id-3" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen>
                    </iframe>
                </div>
                <div class="p-6">
                    <h3 class="font-bold text-lg text-slate-800 mb-2">Campus Tour</h3>
                    <p class="text-slate-600 text-sm">Take a virtual tour of our school facilities and campus.</p>
                </div>
            </div>

            <!-- Add more video cards as needed -->
        </div>

        <!-- Load More Button -->
        <div class="text-center mt-12">
            <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-lg shadow-red-500/50 dark:shadow-lg dark:shadow-red-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Load More</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Add any JavaScript functionality here
    // For example: lazy loading, infinite scroll, or video modal
</script>
@endpush
@endsection
