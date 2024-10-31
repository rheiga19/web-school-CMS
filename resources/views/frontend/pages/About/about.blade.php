@extends('layouts.app')

@section('content')
<div class="bg-slate-50">
    <!-- Hero Section with Parallax -->
    <div class="relative h-[500px] overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('asset/img/Slider-Dokumentasi-Siswa.png') }}" alt="Hero Image" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-red-900/90 to-black/80"></div>
        </div>
        <div class="absolute inset-0 flex items-center">
            <div class="container mx-auto px-4">
                <div class="max-w-3xl">
                    <h1 class="text-5xl md:text-6xl font-bold text-white mb-6 leading-tight">Yayasan Lembaga Guna Cipta</h1>
                    <p class="text-xl text-gray-200 mb-8">Membangun Masa Depan Melalui Pendidikan Berkualitas</p>
                    <!-- <button class="bg-red-600 text-white px-8 py-3 rounded-full font-medium hover:bg-red-700 transition duration-300 transform hover:scale-105">
                        Pelajari Lebih Lanjut
                    </button> -->
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t from-slate-50"></div>
    </div>

    <!-- Stats Section -->
    <div class="container mx-auto px-4 -mt-8 relative z-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl shadow-xl p-6 text-center transform hover:-translate-y-2 transition duration-300">
                <div class="text-3xl font-bold text-red-600 mb-2">3</div>
                <div class="text-gray-600">Sekolah</div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-6 text-center transform hover:-translate-y-2 transition duration-300">
                <div class="text-3xl font-bold text-red-600 mb-2">100+</div>
                <div class="text-gray-600">Guru</div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-6 text-center transform hover:-translate-y-2 transition duration-300">
                <div class="text-3xl font-bold text-red-600 mb-2">1000+</div>
                <div class="text-gray-600">Siswa</div>
            </div>
            <div class="bg-white rounded-2xl shadow-xl p-6 text-center transform hover:-translate-y-2 transition duration-300">
                <div class="text-3xl font-bold text-red-600 mb-2">25+</div>
                <div class="text-gray-600">Tahun</div>
            </div>
        </div>
    </div>

    <!-- Vision & Mission -->
    <div class="container mx-auto px-4 py-20">
        <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden group">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <span class="text-5xl text-red-600 font-bold">01</span>
                        <div class="ml-4">
                            <h2 class="text-2xl font-bold text-gray-800">Visi Kami</h2>
                            <div class="h-1 w-20 bg-red-600 mt-2"></div>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">
                        Terwujudnya generasi unggul yang berintegritas, cerdas dalam ilmu pengetahuan dan teknologi, berlandaskan iman, taqwa, serta berakhlak mulia.
                    </p>
                </div>
            </div>


            <div class="bg-white rounded-3xl shadow-xl overflow-hidden group">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <span class="text-5xl text-red-600 font-bold">02</span>
                        <div class="ml-4">
                            <h2 class="text-2xl font-bold text-gray-800">Misi Kami</h2>
                            <div class="h-1 w-20 bg-red-600 mt-2"></div>
                        </div>
                    </div>
                    <div class="space-y-4 text-gray-600">
                        <p class="leading-relaxed">
                            1. Mengembangkan pendidikan yang seimbang antara ilmu pengetahuan, teknologi, dan spiritualitas dalam membentuk generasi yang beriman dan bertaqwa.
                        </p>
                        <p class="leading-relaxed">
                            2. Mendorong kesadaran akan pentingnya lingkungan hidup serta menjaga kebersihan, kesehatan, dan ketertiban untuk menciptakan lingkungan yang kondusif bagi pendidikan.
                        </p>
                        <p class="leading-relaxed">
                            3. Meningkatkan kualitas pembelajaran dan bimbingan yang kreatif dan inovatif guna mencapai keunggulan akademik dan spiritual siswa.
                        </p>
                        <p class="leading-relaxed">
                            4. Membangun budaya disiplin dan tanggung jawab dalam setiap aktivitas sekolah untuk membentuk karakter unggul siswa.
                        </p>
                        <p class="leading-relaxed">
                            5. Menyiapkan lulusan yang kompeten, baik yang melanjutkan pendidikan ke jenjang lebih tinggi maupun yang siap terjun ke dunia kerja, sesuai dengan kebutuhan masyarakat, dunia usaha, dan industri.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Core Values -->
    <div class="bg-gradient-to-b from-red-900 to-red-800 py-20">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-white mb-16">Nilai-Nilai Utama Kami</h2>
            <div class="grid md:grid-cols-4 gap-8">
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-6 text-white border border-white/20 hover:bg-white/20 transition duration-300">
                    <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-6 transform -rotate-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Keunggulan</h3>
                    <p class="text-gray-200">Mengutamakan kualitas dalam setiap aspek pendidikan</p>
                </div>
                
                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-6 text-white border border-white/20 hover:bg-white/20 transition duration-300">
                    <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-6 transform -rotate-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Integritas</h3>
                    <p class="text-gray-200">Menjunjung tinggi kejujuran dan etika</p>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-6 text-white border border-white/20 hover:bg-white/20 transition duration-300">
                    <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-6 transform -rotate-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Inovasi</h3>
                    <p class="text-gray-200">Mengembangkan metode pembelajaran modern</p>
                </div>

                <div class="bg-white/10 backdrop-blur-lg rounded-3xl p-6 text-white border border-white/20 hover:bg-white/20 transition duration-300">
                    <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center mb-6 transform -rotate-6">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-4">Kolaborasi</h3>
                    <p class="text-gray-200">Membangun kerjasama yang kuat</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Leadership Section -->
    <div class="container mx-auto px-4 py-20">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-16">Kepala Sekolah Guna Cipta</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="group">
                <div class="relative overflow-hidden rounded-3xl shadow-xl">
                    <img src="https://fakeimg.pl/600x400?text=image" alt="Kepala SMP" class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                        <div class="absolute bottom-0 left-0 right-0 p-8">
                            <h3 class="text-2xl font-bold text-white mb-2">Kepala SMP</h3>
                            <p class="text-gray-300">SMP GUNA CIPTA</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group">
                <div class="relative overflow-hidden rounded-3xl shadow-xl">
                    <img src="https://fakeimg.pl/600x400?text=image" alt="Kepala SMA" class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                        <div class="absolute bottom-0 left-0 right-0 p-8">
                            <h3 class="text-2xl font-bold text-white mb-2">Kepala SMA</h3>
                            <p class="text-gray-300">SMA GUNA CIPTA</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group">
                <div class="relative overflow-hidden rounded-3xl shadow-xl">
                    <img src="https://fakeimg.pl/600x400?text=image" alt="Kepala SMK" class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent">
                        <div class="absolute bottom-0 left-0 right-0 p-8">
                            <h3 class="text-2xl font-bold text-white mb-2">Kepala SMK</h3>
                            <p class="text-gray-300">SMK GUNA CIPTA</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
