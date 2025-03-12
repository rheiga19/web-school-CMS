@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <!-- Hero Section with Modern Parallax -->
    <div class="relative h-[60vh] overflow-hidden">
        <img src="{{ asset('asset/img/Slider-Dokumentasi-Siswa.png') }}" alt="School Events" 
             class="absolute inset-0 w-full h-full object-cover transform transition-transform duration-1000 hover:scale-105">
        <div class="absolute inset-0 bg-black/75"></div>
        <div class="absolute inset-0 backdrop-blur-[2px]"></div>
        <div class="container mx-auto px-4 h-full flex items-center justify-center relative z-10">
            <div class="text-center text-white max-w-3xl transform transition-all duration-700">
                <h1 class="text-6xl font-bold mb-4 animate-fade-in drop-shadow-lg">School Events</h1>
                <p class="text-xl text-gray-200 animate-slide-up">Discover upcoming events, activities, and celebrations at Yayasan Lembaga Guna Cipta</p>
            </div>
        </div>
    </div>

    <!-- Modern Filter Section -->
    <div class="container mx-auto px-4 -mt-20 mb-16 relative z-20">
        <div class="bg-white rounded-3xl shadow-2xl p-8 transform hover:shadow-3xl transition-all duration-300">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="group">
                    <label class="text-sm font-medium text-slate-700 block mb-2 transition-colors group-hover:text-red-600">Search Events</label>
                    <input type="text" id="searchEvents" placeholder="Enter keyword..." 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-300">
                </div>
                
                <div class="group">
                    <label class="text-sm font-medium text-slate-700 block mb-2 transition-colors group-hover:text-red-600">Category</label>
                    <select id="eventCategory" 
                            class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none appearance-none bg-white transition-all duration-300">
                        <option value="">All Categories</option>
                        <option value="academic">Academic Events</option>
                        <option value="sports">Sports & Games</option>
                        <option value="cultural">Cultural Events</option>
                        <option value="seminar">Seminars & Workshops</option>
                    </select>
                </div>

                <div class="group">
                    <label class="text-sm font-medium text-slate-700 block mb-2 transition-colors group-hover:text-red-600">Date</label>
                    <input type="date" id="eventDate" 
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent outline-none transition-all duration-300">
                </div>

                <div class="flex items-end">
                    <button id="searchButton" 
                            class="w-full bg-red-600 text-white rounded-xl px-6 py-3 hover:bg-red-700 transform hover:scale-105 transition-all duration-300 font-medium flex items-center justify-center gap-2">
                        <span>Find Events</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Grid with Animation -->
    <div class="container mx-auto px-4 mb-16">
        <h2 class="text-3xl font-bold mb-8 text-slate-800">All Events</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8" id="eventGrid">
            @foreach($event as $item)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                <div class="relative overflow-hidden">
                    <img src="{{ $item->image }}" alt="{{ $item->name }}" 
                         class="w-full h-52 object-cover transition-transform duration-700 hover:scale-110">
                    <div class="absolute top-4 left-4">
                        <span class="px-4 py-2 rounded-full text-sm font-medium
                            @if($item->status == 'complete') bg-green-600
                            @elseif($item->status == 'upcoming') bg-yellow-500
                            @else bg-red-600
                            @endif
                            text-white shadow-lg">
                            {{ $item->status }}
                        </span>
                    </div>
                </div>

                <div class="p-6 space-y-4">
                    <h3 class="font-bold text-xl text-slate-800 hover:text-red-600 transition-colors duration-300">{{ $item->name }}</h3>
                    
                    <div class="flex items-center space-x-4 text-slate-600">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>{{ Carbon\Carbon::parse($item->event_date)->format('F j, Y') }}</span>
                        </div>
                    </div>

                    <div class="flex items-center text-slate-600">
                        <svg class="w-5 h-5 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span>{{ $item->location }}</span>
                    </div>

                    <p class="text-slate-600">{{ Str::limit($item->description, 100) }}</p>

                    <a href="{{ route('singleevent', $item->id) }}" 
                       class="block w-full px-6 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 transform hover:scale-105 transition-all duration-300 font-medium text-center">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Load More Button -->
    <div class="container mx-auto px-4 pb-16 text-center">
        <button id="loadMoreBtn" 
                class="group px-8 py-3 bg-white text-red-600 rounded-xl border-2 border-red-600 hover:bg-red-50 transition-all duration-300 font-medium inline-flex items-center transform hover:scale-105">
            <span>Load More Events</span>
            <svg class="w-5 h-5 ml-2 transform group-hover:translate-y-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>
    </div>
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slide-up {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

.animate-fade-in {
    animation: fade-in 1s ease-out;
}

.animate-slide-up {
    animation: slide-up 0.8s ease-out forwards;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchEvents');
    const categorySelect = document.getElementById('eventCategory');
    const dateInput = document.getElementById('eventDate');
    const searchButton = document.getElementById('searchButton');
    const eventGrid = document.getElementById('eventGrid');
    const loadMoreBtn = document.getElementById('loadMoreBtn');

    // Add your event handling logic here
    searchButton.addEventListener('click', () => {
        // Implement search functionality
    });

    loadMoreBtn.addEventListener('click', () => {
        // Implement load more functionality
    });

    // Optional: Add smooth scroll animation for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            e.preventDefault();
            document.querySelector(anchor.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
});
</script>
@endsection
