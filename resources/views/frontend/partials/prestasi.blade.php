<section class="py-6 md:py-12 bg-gradient-to-b from-white via-gray-50 to-white">
    <div class="container mx-auto px-3 md:px-4">
        <div class="text-center mb-10">
            <span class="text-red-600 font-medium mb-2 block">Our Achievements</span>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Prestasi Kami</h2>
            <div class="h-1 w-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @forelse($gallery as $item)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="relative w-full h-[200px] md:h-[240px] overflow-hidden bg-gray-50">
                        <div class="absolute inset-0 flex items-center justify-center p-6">
                            <img src="{{ $item->image }}" 
                                 alt="{{ $item->title }}" 
                                 class="max-w-full max-h-full w-auto h-auto object-contain transition-transform duration-300 group-hover:scale-105"
                                 loading="lazy">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </div>
                    
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-3 text-gray-800 group-hover:text-red-600 transition-colors">
                            {{ $item->title }}
                        </h3>
                        <p class="text-gray-600 mb-5 line-clamp-3">{{ $item->description }}</p>
                        <div class="flex items-center justify-between">
                            <div class="inline-flex items-center text-red-600 group-hover:translate-x-2 transition-transform">
                                <span class="text-sm font-medium">Selengkapnya</span>
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </div>
                            <span class="text-xs text-gray-400">{{ $item->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white rounded-2xl p-10 text-center shadow-sm border border-gray-100">
                        <div class="w-16 h-16 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                        <p class="text-gray-500 text-lg">Belum ada data prestasi yang ditampilkan</p>
                        <p class="text-gray-400 text-sm mt-2">Prestasi akan ditambahkan segera</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
