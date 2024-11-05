<div class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-center mb-8">Link Terkait</h2>
    
    <div class="swiper-container md:hidden">
        <div class="swiper-wrapper">
            @foreach($linkTerkaits as $link)
            <div class="swiper-slide">
                <a href="{{ $link->url }}" class="block w-full">
                    <img src="{{ $link->image }}" alt="{{ $link->nama }}" class="w-full h-20 object-contain rounded-lg">
                </a>
            </div>
            @endforeach
        </div>
    </div>

    <div class="hidden md:grid grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($linkTerkaits as $link)
        <div class="swiper-slide">
            <a href="{{ $link->url }}" class="block w-full" title="{{ $link->deskripsi }}">
                <img src="{{ $link->image }}" alt="{{ $link->nama }}" class="w-full h-20 object-contain rounded-lg">
            </a>
        </div>
        @endforeach
    </div>
</div>
