@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Event Header -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="relative">
            <img src="https://via.placeholder.com/1200x400" alt="Event Image" class="w-full h-96 object-cover">
            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 p-6">
                <h1 class="text-3xl font-bold text-white">Event Title Example</h1>
                <div class="flex items-center text-white mt-2">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    <span>20 March 2024</span>
                    <i class="fas fa-clock ml-4 mr-2"></i>
                    <span>19:00 WIB</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Event Details -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-8">
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-4">Event Description</h2>
                <div class="prose max-w-none">
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                </div>

                <!-- Event Features -->
                <div class="mt-8">
                    <h3 class="text-xl font-semibold mb-4">Event Features</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Feature 1</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Feature 2</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span>Feature 3</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Event Details</h3>
                <div class="space-y-4">
                    <div>
                        <p class="text-gray-600">Location</p>
                        <p class="font-semibold">Gedung Serbaguna</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Category</p>
                        <p class="font-semibold">Seminar</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Organizer</p>
                        <p class="font-semibold">GUCI Organization</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Price</p>
                        <p class="font-semibold text-xl text-primary">Rp 150.000</p>
                    </div>

                    <!-- Registration Button -->
                    <button class="w-full bg-primary text-white py-3 px-6 rounded-lg font-semibold hover:bg-primary-dark transition duration-300">
                        Register Now
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush
