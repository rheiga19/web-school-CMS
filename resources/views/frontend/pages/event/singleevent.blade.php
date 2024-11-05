@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Event Header -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="relative">
            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-96 object-cover">
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 p-6">
                <h1 class="text-3xl font-bold text-white">{{ $item->name }}</h1>
                <div class="flex items-center text-white mt-2 space-x-4">
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span>{{ Carbon\Carbon::parse($item->event_date)->format('F j, Y') }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-map-marker-alt mr-2"></i>
                        <span>{{ $item->location }}</span>
                    </div>
                    <div class="flex items-center">
                        @if($item->status == 'complete')
                            <span class="px-3 py-1 bg-green-600 text-white rounded-xl text-sm font-medium">{{ $item->status }}</span>
                        @elseif($item->status == 'upcoming')
                            <span class="px-3 py-1 bg-yellow-500 text-white rounded-xl text-sm font-medium">{{ $item->status }}</span>
                        @elseif($item->status == 'ongoing')
                            <span class="px-3 py-1 bg-red-600 text-white rounded-xl text-sm font-medium">{{ $item->status }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Details -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8">
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Event Description</h2>
                <div class="prose max-w-none text-gray-600">
                    {!! $item->description !!}
                </div>

                <!-- Event Features -->
                <div class="mt-8">
                    <h3 class="text-xl font-semibold mb-4">Event Details</h3>
                    <ul class="space-y-4">
                        <li class="flex items-center">
                            <i class="fas fa-clock text-red-500 mr-3 w-5"></i>
                            <div>
                                <span class="font-semibold">Date and Time</span>
                                <p class="text-gray-600">{{ Carbon\Carbon::parse($item->event_date)->format('l, F j, Y') }}</p>
                            </div>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-map-marker-alt text-red-500 mr-3 w-5"></i>
                            <div>
                                <span class="font-semibold">Location</span>
                                <p class="text-gray-600">{{ $item->location }}</p>
                            </div>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-tag text-red-500 mr-3 w-5"></i>
                            <div>
                                <span class="font-semibold">Status</span>
                                <p class="text-gray-600">{{ $item->status }}</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Back to Events Button -->
            <div class="mt-6">
                <a href="{{ route('event') }}" class="inline-flex items-center text-red-600 hover:text-red-700">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Events
                </a>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-8">
                <h3 class="text-xl font-bold mb-4">Event Information</h3>
                <div class="space-y-4">
                    <div class="p-4 bg-red-50 rounded-lg">
                        <h4 class="font-semibold text-red-700 mb-2">Important Notice</h4>
                        <p class="text-sm text-red-600">Please arrive 15 minutes before the event starts. Don't forget to bring your registration confirmation.</p>
                    </div>

                    <div class="border-t pt-4">
                        <h4 class="font-semibold mb-2">Share This Event</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-600 hover:text-red-600 transition duration-300">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="text-gray-600 hover:text-red-600 transition duration-300">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="text-gray-600 hover:text-red-600 transition duration-300">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="text-gray-600 hover:text-red-600 transition duration-300">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        </div>
                    </div>

                    <div class="border-t pt-4">
                        <button class="w-full bg-red-600 text-white py-3 px-6 rounded-lg font-semibold hover:bg-red-700 transition duration-300 flex items-center justify-center">
                            <i class="fas fa-ticket-alt mr-2"></i>
                            Register Now
                        </button>
                    </div>

                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-users mr-2"></i>
                            <span>Limited to 100 participants</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush
