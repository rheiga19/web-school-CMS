<div class="slider-container relative w-full -mt-[1px]">
    <div class="slider-wrapper relative h-[300px] md:h-[400px] lg:h-[500px] overflow-hidden">
        <div class="slide" data-active>
            <img src="{{ asset('asset/img/Pimpinan.png') }}" class="slide-img" alt="Pimpinan">
        </div>
        <div class="slide">
            <img src="{{ asset('asset/img/Kepsek-Smp.png') }}" class="slide-img" alt="Kepsek SMP">
        </div>
        <div class="slide">
            <img src="{{ asset('asset/img/Kepsek-Sma.png') }}" class="slide-img" alt="Kepsek SMA">
        </div>
        <div class="slide">
            <img src="{{ asset('asset/img/Kepsek-Smk.png') }}" class="slide-img" alt="Kepsek SMK">
        </div>
        <div class="slide">
            <img src="{{ asset('asset/img/Slider-Dokumentasi-Siswa.png') }}" class="slide-img" alt="Dokumentasi Siswa">
        </div>
    </div>
</div>

<style>
.slider-wrapper {
    position: relative;
}

.slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity 0.5s ease-in-out;
}

.slide[data-active] {
    opacity: 1;
}

.slide-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    background: white;
}

@media (min-width: 768px) {
    .slide-img {
        object-fit: contain;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const slides = document.querySelectorAll('.slide');
    let currentSlide = 0;
    
    function showSlide(index) {
        slides.forEach(slide => slide.removeAttribute('data-active'));
        slides[index].setAttribute('data-active', '');
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    // Auto advance every 4 seconds
    setInterval(nextSlide, 4000);
});
</script>
