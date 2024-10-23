@extends('layouts.app')

@section('content')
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
            <button class="px-6 py-2 bg-white rounded-full shadow-sm hover:shadow-md transition text-slate-700 hover:bg-blue-600 hover:text-white">Events</button>
            <button class="px-6 py-2 bg-white rounded-full shadow-sm hover:shadow-md transition text-slate-700 hover:bg-blue-600 hover:text-white">Campus</button>
            <button class="px-6 py-2 bg-white rounded-full shadow-sm hover:shadow-md transition text-slate-700 hover:bg-blue-600 hover:text-white">Activities</button>
        </div>
    </div>

    <!-- Masonry Grid -->
    <div class="container mx-auto px-4">
        <div class="columns-1 md:columns-2 lg:columns-3 xl:columns-4 gap-4 space-y-4">
            <!-- Gallery Items -->
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
            <div class="break-inside-avoid">
                <img src="https://fakeimg.pl/600x400?text=image" alt="Gallery Image" class="rounded-xl shadow-sm hover:shadow-xl transition cursor-pointer w-full">
            </div>
        </div>
    </div>

    <!-- Load More Button -->
    <div class="text-center mt-12">
            <button type="button" class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-lg shadow-red-500/50 dark:shadow-lg dark:shadow-red-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2">Load More</button>
        </div>
</div>

@push('scripts')
<script>
    // Add lightbox functionality
    document.querySelectorAll('img').forEach(image => {
        image.addEventListener('click', () => {
            // Add your lightbox logic here
        });
    });
</script>
@endpush
@endsection
