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
    <section class="container mx-auto px-4 py-20">
        <div class="grid md:grid-cols-2 gap-12">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden group hover:shadow-2xl transition-all duration-300">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center text-3xl font-bold text-white transform -rotate-6 group-hover:rotate-0 transition-transform duration-300">
                            01
                        </div>
                        <div class="ml-6">
                            <h2 class="text-2xl font-bold text-gray-800">Visi Kami</h2>
                            <div class="h-1 w-20 bg-red-600 mt-2"></div>
                        </div>
                    </div>
                    <p class="text-gray-600 leading-relaxed">
                        Terwujudnya generasi unggul yang berintegritas, cerdas dalam ilmu pengetahuan dan teknologi, berlandaskan iman, taqwa, serta berakhlak mulia.
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden group hover:shadow-2xl transition-all duration-300">
                <div class="p-8">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-red-600 rounded-2xl flex items-center justify-center text-3xl font-bold text-white transform -rotate-6 group-hover:rotate-0 transition-transform duration-300">
                            02
                        </div>
                        <div class="ml-6">
                            <h2 class="text-2xl font-bold text-gray-800">Misi Kami</h2>
                            <div class="h-1 w-20 bg-red-600 mt-2"></div>
                        </div>
                    </div>
                    <div class="space-y-4 text-gray-600">
                        <p class="leading-relaxed flex items-start gap-3">
                            <span class="text-red-600 font-bold">1.</span>
                            Mengembangkan pendidikan yang seimbang antara ilmu pengetahuan, teknologi, dan spiritualitas dalam membentuk generasi yang beriman dan bertaqwa.
                        </p>
                        <p class="leading-relaxed flex items-start gap-3">
                            <span class="text-red-600 font-bold">2.</span>
                            Mendorong kesadaran akan pentingnya lingkungan hidup serta menjaga kebersihan, kesehatan, dan ketertiban untuk menciptakan lingkungan yang kondusif bagi pendidikan.
                        </p>
                        <p class="leading-relaxed flex items-start gap-3">
                            <span class="text-red-600 font-bold">3.</span>
                            Meningkatkan kualitas pembelajaran dan bimbingan yang kreatif dan inovatif guna mencapai keunggulan akademik dan spiritual siswa.
                        </p>
                        <p class="leading-relaxed flex items-start gap-3">
                            <span class="text-red-600 font-bold">4.</span>
                            Membangun budaya disiplin dan tanggung jawab dalam setiap aktivitas sekolah untuk membentuk karakter unggul siswa.
                        </p>
                        <p class="leading-relaxed flex items-start gap-3">
                            <span class="text-red-600 font-bold">5.</span>
                            Menyiapkan lulusan yang kompeten, baik yang melanjutkan pendidikan ke jenjang lebih tinggi maupun yang siap terjun ke dunia kerja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Leadership Section -->
    <div class="container mx-auto px-4 py-20">
        <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 mb-16">Kepala Sekolah Guna Cipta</h2>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="group">
                <div class="relative overflow-hidden rounded-3xl shadow-xl">
                    <img src="{{ asset('asset/img/Asep.jpg') }}" alt="Kepala SMP" class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-500">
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
                    <img src="{{ asset('asset/img/Egies.jpg') }}" alt="Kepala SMA" class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-500">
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
                    <img src="{{ asset('asset/img/Fadlan.jpg') }}" alt="Kepala SMK" class="w-full h-96 object-cover transform group-hover:scale-110 transition duration-500">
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
