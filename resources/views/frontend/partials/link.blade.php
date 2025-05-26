<section class="py-6 md:py-12">
    <div class="container mx-auto px-3 md:px-4">
        <div class="text-center mb-10">
            <span class="text-red-600 font-medium mb-2 block">Quick Access</span>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Link Terkait</h2>
            <div class="h-1 w-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <div class="flex flex-wrap justify-center gap-6 max-w-6xl mx-auto">
            @forelse($linkTerkaits as $link)
                <a href="{{ $link->url }}" 
                   class="transition-transform duration-300 hover:scale-110"
                   target="_blank"
                   rel="noopener noreferrer">
                    <img src="{{ $link->image }}" 
                         alt="{{ $link->nama }}" 
                         class="object-cover rounded-xl"
                         style="width: 70px; height: 70px;"
                         loading="lazy">
                </a>
            @empty
                <div class="w-full text-center py-12">
                    <p class="text-gray-500 text-lg">Belum ada link terkait saat ini</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
