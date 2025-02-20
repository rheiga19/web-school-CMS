<section class="py-6 md:py-12 bg-gradient-to-b from-white via-gray-50 to-white">
    <div class="container mx-auto px-3 md:px-4">
        <div class="text-center mb-10">
            <span class="text-red-600 font-medium mb-2 block">Quick Access</span>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Link Terkait</h2>
            <div class="h-1 w-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 max-w-6xl mx-auto">
            @forelse($linkTerkaits as $link)
                <a href="{{ $link->url }}" 
                   class="group bg-white p-6 rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100"
                   target="_blank"
                   rel="noopener noreferrer">
                    <div class="relative w-full aspect-square flex items-center justify-center bg-gray-50 rounded-xl mb-4">
                        <img src="{{ $link->image }}" 
                             alt="{{ $link->nama }}" 
                             class="w-full h-full object-contain p-4 transition-transform duration-300 group-hover:scale-110"
                             loading="lazy">
                    </div>
                    <p class="text-sm font-medium text-center text-gray-700 group-hover:text-red-600 transition-colors line-clamp-2">
                        {{ $link->nama }}
                    </p>
                </a>
            @empty
                <div class="col-span-full">
                    <div class="bg-white rounded-2xl p-10 text-center shadow-sm border border-gray-100">
                        <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                            </svg>
                        </div>
                        <p class="text-gray-500 text-lg">Belum ada link terkait saat ini</p>
                        <p class="text-gray-400 text-sm mt-2">Link akan ditambahkan segera</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
