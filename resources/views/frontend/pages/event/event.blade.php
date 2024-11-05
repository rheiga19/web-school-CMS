@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <!-- Hero Section with Parallax Effect -->
    <div class="relative h-80 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-red-700 to-red-900">
            <div class="absolute inset-0 bg-black/30"></div>
        </div>
        <div class="container mx-auto px-4 h-full flex items-center justify-center relative z-10">
            <div class="text-center text-white max-w-3xl">
                <h1 class="text-5xl font-bold mb-4">School Events</h1>
                <p class="text-xl text-red-100">Discover upcoming events, activities, and celebrations at Yayasan Lembaga Guna Cipta</p>
            </div>
        </div>
    </div>

    <!-- Event Filter Section -->
    <div class="container mx-auto px-4 -mt-10 mb-16 relative z-20">
        <div class="bg-white rounded-2xl shadow-xl p-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-700">Search Events</label>
                    <input type="text" placeholder="Enter keyword..." class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-red-500 focus:outline-none">
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-700">Category</label>
                    <select class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-red-500 focus:outline-none">
                        <option value="">All Categories</option>
                        <option value="academic">Academic Events</option>
                        <option value="sports">Sports & Games</option>
                        <option value="cultural">Cultural Events</option>
                        <option value="seminar">Seminars & Workshops</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-sm font-medium text-slate-700">Date</label>
                    <input type="date" class="w-full px-4 py-2.5 border rounded-xl focus:ring-2 focus:ring-red-500 focus:outline-none">
                </div>
                <div class="flex items-end">
                    <button class="w-full bg-red-600 text-white rounded-xl px-6 py-2.5 hover:bg-red-700 transition duration-300 font-medium">
                        Find Events
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Events Grid -->
    <div class="container mx-auto px-4 mb-16">
        <h2 class="text-2xl font-bold mb-8 text-slate-800">All Events</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($event as $item)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300 group">
                <div class="relative">
                    <img src="{{ $item->image }}" alt="{{ $item->name }}" class="w-full h-52 object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute top-4 left-4">
                        @if($item->status == 'complete')
                            <span class="px-3 py-1 bg-green-600 text-white rounded-xl text-sm font-medium">{{ $item->status }}</span>
                        @elseif($item->status == 'upcoming')
                            <span class="px-3 py-1 bg-yellow-500 text-white rounded-xl text-sm font-medium">{{ $item->status }}</span>
                        @elseif($item->status == 'ongoing')
                            <span class="px-3 py-1 bg-red-600 text-white rounded-xl text-sm font-medium">{{ $item->status }}</span>
                        @endif
                    </div>
                </div>
                <div class="p-6">
                    <div class="mb-4">
                        <h3 class="font-bold text-xl mb-2 text-slate-800">{{ $item->name }}</h3>
                        <div class="flex items-center space-x-4 text-slate-600 text-sm">
                            <div class="flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                <span>{{ Carbon\Carbon::parse($item->event_date)->format('F j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center mb-4 text-slate-600 text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        </svg>
                        <span>{{ $item->location }}</span>
                    </div>

                    <p class="text-slate-600 text-sm mb-6">{{ Str::limit($item->description, 100) }}</p>

                    <a href="{{ route('singleevent', $item->id) }}" class="w-full px-6 py-2.5 bg-red-600 text-white rounded-xl hover:bg-red-700 transition duration-300 font-medium inline-block text-center">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Load More Section -->
    <div class="container mx-auto px-4 pb-16 text-center">
        <button class="px-8 py-3 bg-white text-red-600 rounded-xl border-2 border-red-600 hover:bg-red-50 transition duration-300 font-medium inline-flex items-center">
            <span>Load More Events</span>
            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    </div>
</div>
@endsection
