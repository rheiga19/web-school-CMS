@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <!-- Hero Section -->
    <div class="relative py-24 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-black/75"></div>
            <div class="absolute inset-0 bg-[url('/public/assets/img/pattern.svg')] opacity-20"></div>
        </div>
        <div class="relative container mx-auto px-4">
            <h1 class="text-5xl md:text-6xl font-bold text-white text-center mb-6 animate-fade-in">Connect With Us</h1>
            <p class="text-xl text-gray-200 text-center max-w-2xl mx-auto animate-slide-up">Stay updated with our latest news and activities through our social media channels</p>
        </div>
    </div>

    <!-- Social Media Grid -->
    <div class="container mx-auto px-4 -mt-20 pb-24">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($sosmeds as $sosmed)
                @if($sosmed->status == 'active')
                    <div class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                        <div class="flex items-center mb-8">
                            <div class="w-16 h-16 
                                @if(strpos($sosmed->icon, 'instagram') !== false)
                                    bg-gradient-to-br from-pink-500 via-red-500 to-yellow-500
                                @elseif(strpos($sosmed->icon, 'facebook') !== false)
                                    bg-blue-600
                                @elseif(strpos($sosmed->icon, 'youtube') !== false)
                                    bg-red-600
                                @elseif(strpos($sosmed->icon, 'twitter') !== false || strpos($sosmed->icon, 'x-twitter') !== false)
                                    bg-black
                                @elseif(strpos($sosmed->icon, 'tiktok') !== false)
                                    bg-black
                                @else
                                    bg-gray-700
                                @endif
                                rounded-2xl flex items-center justify-center transform group-hover:rotate-6 transition-transform duration-300">
                                <i class="{{ $sosmed->icon }} text-3xl text-white"></i>
                            </div>
                            <div class="ml-6">
                                <h3 class="text-2xl font-bold text-gray-800">{{ $sosmed->name }}</h3>
                                <p class="text-gray-500">{{ parse_url($sosmed->url, PHP_URL_HOST) }}</p>
                            </div>
                        </div>
                        <p class="text-gray-600 mb-8 leading-relaxed">Follow our {{ $sosmed->name }} for daily updates, student activities, and behind-the-scenes moments at our school.</p>
                        <a href="{{ $sosmed->url }}" target="_blank" 
                           class="inline-flex items-center 
                           @if(strpos($sosmed->icon, 'instagram') !== false)
                               text-pink-600 hover:text-pink-700
                           @elseif(strpos($sosmed->icon, 'facebook') !== false)
                               text-blue-600 hover:text-blue-700
                           @elseif(strpos($sosmed->icon, 'youtube') !== false)
                               text-red-600 hover:text-red-700
                           @elseif(strpos($sosmed->icon, 'twitter') !== false || strpos($sosmed->icon, 'x-twitter') !== false)
                               text-blue-400 hover:text-blue-500
                           @elseif(strpos($sosmed->icon, 'tiktok') !== false)
                               text-black hover:text-gray-800
                           @else
                               text-gray-700 hover:text-gray-800
                           @endif
                           group/link">
                            <span class="font-medium">Visit {{ $sosmed->name }}</span>
                            <svg class="w-5 h-5 ml-2 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>
                    </div>
                @endif
            @empty
                <!-- Fallback jika tidak ada data sosial media -->
                <!-- Instagram Card -->
                <div class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-500 via-red-500 to-yellow-500 rounded-2xl flex items-center justify-center transform group-hover:rotate-6 transition-transform duration-300">
                            <i class="fab fa-instagram text-3xl text-white"></i>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-bold text-gray-800">Instagram</h3>
                            <p class="text-gray-500">@gunacipta.official</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-8 leading-relaxed">Follow our Instagram for daily updates, student activities, and behind-the-scenes moments at our school.</p>
                    <a href="https://www.instagram.com/ylpgunacipta/" target="_blank" 
                       class="inline-flex items-center text-pink-600 hover:text-pink-700 group/link">
                        <span class="font-medium">Visit Instagram</span>
                        <svg class="w-5 h-5 ml-2 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <!-- Facebook Card -->
                <div class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-16 h-16 bg-blue-600 rounded-2xl flex items-center justify-center transform group-hover:rotate-6 transition-transform duration-300">
                            <i class="fab fa-facebook-f text-3xl text-white"></i>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-bold text-gray-800">Facebook</h3>
                            <p class="text-gray-500">Yayasan Guna Cipta</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-8 leading-relaxed">Join our Facebook community to stay connected with school events and announcements.</p>
                    <a href="https://facebook.com/gunacipta" target="_blank" 
                       class="inline-flex items-center text-blue-600 hover:text-blue-700 group/link">
                        <span class="font-medium">Visit Facebook</span>
                        <svg class="w-5 h-5 ml-2 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>

                <!-- YouTube Card -->
                <div class="group bg-white rounded-3xl p-8 shadow-xl hover:shadow-2xl transform hover:-translate-y-2 transition-all duration-300">
                    <div class="flex items-center mb-8">
                        <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center transform group-hover:rotate-6 transition-transform duration-300">
                            <i class="fab fa-youtube text-3xl text-white"></i>
                        </div>
                        <div class="ml-6">
                            <h3 class="text-2xl font-bold text-gray-800">YouTube</h3>
                            <p class="text-gray-500">Guna Cipta Channel</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-8 leading-relaxed">Subscribe to our YouTube channel for educational content and school event highlights.</p>
                    <a href="https://www.youtube.com/@officialgunacipta" target="_blank" 
                       class="inline-flex items-center text-red-600 hover:text-red-700 group/link">
                        <span class="font-medium">Visit YouTube</span>
                        <svg class="w-5 h-5 ml-2 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Featured Content -->
    <div class="container mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold mb-12 text-center">Featured Content</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- YouTube Feature -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="aspect-video">
                    <iframe class="w-full h-full" 
                            src="https://www.youtube.com/embed/{{ $latestVideo ?? 'VIDEO_ID' }}" 
                            frameborder="0" 
                            allowfullscreen></iframe>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Latest YouTube Video</h3>
                    <p class="text-gray-600">Watch our latest school event coverage and educational content.</p>
                </div>
            </div>

            <!-- Instagram Feature -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                <div class="grid grid-cols-2 gap-1">
                    @if(isset($instagramPosts) && count($instagramPosts) > 0)
                        @foreach($instagramPosts as $post)
                            <img src="{{ $post }}" class="w-full h-48 object-cover" alt="Instagram Post">
                        @endforeach
                    @else
                        <img src="{{ asset('assets/img/placeholder-image.jpg') }}" class="w-full h-48 object-cover" alt="Instagram Post">
                        <img src="{{ asset('assets/img/placeholder-image.jpg') }}" class="w-full h-48 object-cover" alt="Instagram Post">
                        <img src="{{ asset('assets/img/placeholder-image.jpg') }}" class="w-full h-48 object-cover" alt="Instagram Post">
                        <img src="{{ asset('assets/img/placeholder-image.jpg') }}" class="w-full h-48 object-cover" alt="Instagram Post">
                    @endif
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Instagram Highlights</h3>
                    <p class="text-gray-600">Check out our most popular Instagram posts.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-20px); }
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

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush
@endsection
