@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex flex-col items-center justify-center px-4">
    <div class="max-w-lg w-full text-center">
        <div class="relative w-100 h-100 mx-auto mb-8">
            <img src="{{ asset('asset/img/404.svg') }}" alt="404" class="w-full h-full object-contain animate-float">
        </div>
        
        <div class="space-y-6">
            <p class="text-gray-600">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
            
            <div class="flex justify-center gap-4">
                <a href="{{ url('/') }}" 
                   class="inline-flex items-center px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transform hover:scale-105 transition-all duration-300 shadow-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.animate-float {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-20px);
    }
    100% {
        transform: translateY(0px);
    }
}
</style>

@endsection
