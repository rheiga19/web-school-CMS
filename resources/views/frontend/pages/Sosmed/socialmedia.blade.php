@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <!-- Hero Section -->
    <div class="relative bg-red-900 py-20">
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-r from-red-900 to-red-800 opacity-90"></div>
        </div>
        <div class="relative container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold text-white text-center mb-4">Media Sosial Kami</h1>
            <p class="text-xl text-gray-200 text-center">Tetap terhubung dengan kami melalui platform media sosial</p>
        </div>
    </div>

    <!-- Social Media Grid -->
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Instagram Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-xl transition duration-300">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-tr from-pink-500 via-red-500 to-yellow-500 rounded-lg flex items-center justify-center">
                            <i class="fab fa-instagram text-2xl text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-800">Instagram</h3>
                            <p class="text-gray-500">@gunacipta.official</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">Ikuti kami di Instagram untuk melihat kegiatan terbaru dan prestasi siswa kami.</p>
                    <a href="https://www.instagram.com/ylpgunacipta/" target="_blank" class="inline-flex items-center text-pink-600 hover:text-pink-700">
                        Kunjungi Instagram
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Facebook Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-xl transition duration-300">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <i class="fab fa-facebook-f text-2xl text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-800">Facebook</h3>
                            <p class="text-gray-500">Yayasan Guna Cipta</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">Bergabung dengan komunitas Facebook kami untuk informasi terkini.</p>
                    <a href="https://facebook.com/gunacipta" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-700">
                        Kunjungi Facebook
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- YouTube Card -->
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden group hover:shadow-xl transition duration-300">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-red-600 rounded-lg flex items-center justify-center">
                            <i class="fab fa-youtube text-2xl text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-gray-800">YouTube</h3>
                            <p class="text-gray-500">Guna Cipta Channel</p>
                        </div>
                    </div>
                    <p class="text-gray-600 mb-6">Tonton video-video menarik tentang kegiatan sekolah di channel YouTube kami.</p>
                    <a href="https://www.youtube.com/@officialgunacipta" target="_blank" class="inline-flex items-center text-red-600 hover:text-red-700">
                        Kunjungi YouTube
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
</div>

<!-- Add Font Awesome for social media icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
@endsection
