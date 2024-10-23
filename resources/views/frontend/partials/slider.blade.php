<div id="custom-controls-gallery" class="relative w-full" data-carousel="slide">
    <!-- Carousel wrapper -->
    <div class="relative h-[600px]">
        <!-- Item 1 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="{{ asset('asset/img/Pimpinan.png') }}" class="absolute block w-full h-full object-contain bg-white" alt="Pimpinan">
        </div>

        <!-- Item 2 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
            <img src="{{ asset('asset/img/Kepsek-Smp.png') }}" class="absolute block w-full h-full object-contain bg-white" alt="Kepsek SMP">
        </div>

        <!-- Item 3 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="{{ asset('asset/img/Kepsek-Sma.png') }}" class="absolute block w-full h-full object-contain bg-white" alt="Kepsek SMA">
        </div>

        <!-- Item 4 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="{{ asset('asset/img/Kepsek-Smk.png') }}" class="absolute block w-full h-full object-contain bg-white" alt="Kepsek SMK">
        </div>

        <!-- Item 5 -->
        <div class="hidden duration-700 ease-in-out" data-carousel-item>
            <img src="{{ asset('asset/img/Slider-Dokumentasi-Siswa.png') }}" class="absolute block w-full h-full object-contain bg-white" alt="Dokumentasi Siswa">
        </div>
    </div>

    <!-- Slider controls -->
    <button type="button" class="absolute top-1/2 start-5 z-30 flex items-center justify-center h-10 w-10 bg-red-600/50 hover:bg-red-600 rounded-full cursor-pointer group focus:outline-none -translate-y-1/2" data-carousel-prev>
        <svg class="w-4 h-4 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 1 1 5l4 4"/>
        </svg>
    </button>
    <button type="button" class="absolute top-1/2 end-5 z-30 flex items-center justify-center h-10 w-10 bg-red-600/50 hover:bg-red-600 rounded-full cursor-pointer group focus:outline-none -translate-y-1/2" data-carousel-next>
        <svg class="w-4 h-4 text-white rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
        </svg>
    </button>

    <!-- Slider indicators -->
    <div class="absolute bottom-5 left-1/2 z-30 flex space-x-3 -translate-x-1/2">
        <button type="button" class="w-3 h-3 rounded-full bg-red-600/50 hover:bg-red-600" aria-current="true" aria-label="Slide 1" data-carousel-slide-to="0"></button>
        <button type="button" class="w-3 h-3 rounded-full bg-red-600/50 hover:bg-red-600" aria-current="false" aria-label="Slide 2" data-carousel-slide-to="1"></button>
        <button type="button" class="w-3 h-3 rounded-full bg-red-600/50 hover:bg-red-600" aria-current="false" aria-label="Slide 3" data-carousel-slide-to="2"></button>
        <button type="button" class="w-3 h-3 rounded-full bg-red-600/50 hover:bg-red-600" aria-current="false" aria-label="Slide 4" data-carousel-slide-to="3"></button>
        <button type="button" class="w-3 h-3 rounded-full bg-red-600/50 hover:bg-red-600" aria-current="false" aria-label="Slide 5" data-carousel-slide-to="4"></button>
    </div>
</div>
