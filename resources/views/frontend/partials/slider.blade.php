<div class="slider-container relative w-full -mt-[1px]">
    <div class="slider-wrapper relative h-[220px] sm:h-[320px] md:h-[420px] lg:h-[520px] overflow-hidden bg-slate-100">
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
        <button id="prevSlide" type="button" aria-label="Slide sebelumnya" class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white/90 text-red-800 shadow-lg hidden sm:flex items-center justify-center hover:bg-white transition">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button id="nextSlide" type="button" aria-label="Slide berikutnya" class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 md:w-12 md:h-12 rounded-full bg-white/90 text-red-800 shadow-lg hidden sm:flex items-center justify-center hover:bg-white transition">
            <i class="fas fa-chevron-right"></i>
        </button>
        <div id="sliderDots" class="absolute bottom-3 left-1/2 -translate-x-1/2 flex gap-2 rounded-full bg-black/20 px-3 py-2 backdrop-blur"></div>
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
    object-fit: contain;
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
    const dotsContainer = document.getElementById('sliderDots');
    let currentSlide = 0;
    let timer;

    dotsContainer.innerHTML = '';
    slides.forEach((_, index) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', `Tampilkan slide ${index + 1}`);
        dot.className = 'w-2 h-2 rounded-full bg-white/60 transition-all';
        dot.addEventListener('click', () => showSlide(index));
        dotsContainer.appendChild(dot);
    });
    
    function showSlide(index) {
        slides.forEach(slide => slide.removeAttribute('data-active'));
        slides[index].setAttribute('data-active', '');
        [...dotsContainer.children].forEach((dot, dotIndex) => {
            dot.className = dotIndex === index
                ? 'w-6 h-2 rounded-full bg-white transition-all'
                : 'w-2 h-2 rounded-full bg-white/60 transition-all';
        });
        currentSlide = index;
        clearInterval(timer);
        timer = setInterval(nextSlide, 5000);
    }
    
    function nextSlide() {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }

    document.getElementById('prevSlide').addEventListener('click', () => showSlide((currentSlide - 1 + slides.length) % slides.length));
    document.getElementById('nextSlide').addEventListener('click', nextSlide);
    showSlide(0);
});
</script>
