<section class="py-14 md:py-20 bg-slate-50">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-10">
            <span class="text-red-600 text-sm font-semibold uppercase tracking-[0.24em]">Pilihan Pendidikan</span>
            <h2 class="mt-2 text-2xl md:text-4xl font-bold text-slate-900">Jenjang Pendidikan</h2>
            <div class="h-1 w-20 bg-red-600 rounded-full mx-auto mt-3"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-5xl mx-auto">
            <!-- SMP Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-xl transition-all p-6 transform hover:-translate-y-1 duration-300">
                <div class="flex flex-col items-center">
                    <div class="w-24 h-24 mb-4 p-4 bg-red-50 rounded-full flex items-center justify-center">
                        <img src="{{ asset('asset/img/smpgunacipta.png') }}" alt="SMP Logo" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Sekolah Menengah Pertama</h3>
                    <p class="text-sm text-gray-600 text-center">SMP Gunacipta</p>
                </div>
            </div>

            <!-- SMA Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-xl transition-all p-6 transform hover:-translate-y-1 duration-300">
                <div class="flex flex-col items-center">
                    <div class="w-24 h-24 mb-4 p-4 bg-red-50 rounded-full flex items-center justify-center">
                        <img src="{{ asset('asset/img/smagunacipta.png') }}" alt="SMA Logo" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Sekolah Menengah Atas</h3>
                    <p class="text-sm text-gray-600 text-center">SMA Gunacipta</p>
                </div>
            </div>

            <!-- SMK Card -->
            <div class="bg-white rounded-2xl border border-slate-100 shadow-lg hover:shadow-xl transition-all p-6 transform hover:-translate-y-1 duration-300">
                <div class="flex flex-col items-center">
                    <div class="w-24 h-24 mb-4 p-4 bg-red-50 rounded-full flex items-center justify-center">
                        <img src="{{ asset('asset/img/smkgunacipta.png') }}" alt="SMK Logo" class="w-full h-full object-contain">
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">Sekolah Menengah Kejuruan</h3>
                    <p class="text-sm text-gray-600 text-center">SMK Gunacipta</p>
                </div>
            </div>
        </div>
    </div>
</section>
