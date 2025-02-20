<div id="auto-carousel" class="relative w-full -mt-[1px]">
    <div class="relative h-[300px] md:h-[400px] lg:h-[500px]">
        <!-- Item 1 -->
        <div class="absolute w-full h-full" data-carousel-item>
            <img src="{{ asset('asset/img/Pimpinan.png') }}" class="absolute block w-full h-full object-cover md:object-contain bg-white" alt="Pimpinan">
        </div>

        <!-- Item 2 -->
        <div class="absolute w-full h-full" data-carousel-item>
            <img src="{{ asset('asset/img/Kepsek-Smp.png') }}" class="absolute block w-full h-full object-cover md:object-contain bg-white" alt="Kepsek SMP">
        </div>

        <!-- Item 3 -->
        <div class="absolute w-full h-full" data-carousel-item>
            <img src="{{ asset('asset/img/Kepsek-Sma.png') }}" class="absolute block w-full h-full object-cover md:object-contain bg-white" alt="Kepsek SMA">
        </div>

        <!-- Item 4 -->
        <div class="absolute w-full h-full" data-carousel-item>
            <img src="{{ asset('asset/img/Kepsek-Smk.png') }}" class="absolute block w-full h-full object-cover md:object-contain bg-white" alt="Kepsek SMK">
        </div>

        <!-- Item 5 -->
        <div class="absolute w-full h-full" data-carousel-item>
            <img src="{{ asset('asset/img/Slider-Dokumentasi-Siswa.png') }}" class="absolute block w-full h-full object-cover md:object-contain bg-white" alt="Dokumentasi Siswa">
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const items = document.querySelectorAll('[data-carousel-item]');
    let currentIndex = 0;

    function showSlide(index) {
        items.forEach(item => item.style.display = 'none');
        items[index].style.display = 'block';
    }

    function nextSlide() {
        currentIndex = (currentIndex + 1) % items.length;
        showSlide(currentIndex);
    }

    // Show first slide
    showSlide(0);

    // Rotate slides every 4 seconds
    setInterval(nextSlide, 4000);
});
</script>
