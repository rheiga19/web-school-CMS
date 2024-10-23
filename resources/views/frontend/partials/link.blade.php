<div class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-center mb-8">Link Terkait</h2>
    <div class="swiper-container md:hidden">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/smpgunacipta.png') }}" alt="Link 1" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/smagunacipta.png') }}" alt="Link 2" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/smkgunacipta.png') }}" alt="Link 3" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="Link 4" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="Link 4" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="Link 4" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
        </div>
    </div>
    <div class="hidden md:grid grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- Desktop version (same as before) -->
         <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/smpgunacipta.png') }}" alt="Link 1" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/smagunacipta.png') }}" alt="Link 2" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/smkgunacipta.png') }}" alt="Link 3" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="Link 4" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="Link 4" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            <div class="swiper-slide">
                <a href="#" class="block w-full">
                    <img src="{{ asset('asset/img/logo.png') }}" alt="Link 4" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Swiper('.swiper-container', {
            slidesPerView: 1,
            spaceBetween: 10,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            loop: true,
        });
    });
</script>
