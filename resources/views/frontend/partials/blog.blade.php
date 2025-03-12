<section class="py-6 md:py-12 bg-gradient-to-b from-white via-gray-50 to-white">
    <div class="container mx-auto px-3 md:px-4">
        <div class="text-center mb-10">
            <span class="text-red-600 font-medium mb-2 block">Latest News</span>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Berita Terkini</h2>
            <div class="h-1 w-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @forelse($blogs as $blog)
                <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 border border-gray-100">
                    <div class="relative w-full h-[220px] md:h-[260px] bg-gray-50 flex items-center justify-center">
                        <img src="{{ $blog->image }}" 
                             alt="{{ $blog->title }}" 
                             class="w-full h-full object-contain p-4"
                             loading="lazy">
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center gap-4 mb-3">
                            <span class="text-sm text-gray-500">
                                {{ $blog->created_at->format('d M Y') }}
                            </span>
                            <span class="text-sm px-3 py-1 bg-red-50 text-red-600 rounded-full">
                                {{ $blog->category }}
                            </span>
                        </div>

                        <h3 class="text-xl font-bold mb-3 text-gray-800 group-hover:text-red-600 transition-colors line-clamp-2">
                            {{ $blog->title }}
                        </h3>
                        
                        <p class="text-gray-600 mb-5 line-clamp-3">
                            {!! strip_tags($blog->description) !!}
                        </p>

                        <a href="{{ route('blog.show', $blog->slug) }}" 
                           class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition-all">
                            Baca Selengkapnya
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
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
                        <p class="text-gray-500 text-lg">Belum ada artikel yang tersedia</p>
                        <p class="text-gray-400 text-sm mt-2">Artikel akan ditambahkan segera</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('blog') }}" 
               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-medium rounded-xl hover:from-red-700 hover:to-red-800 transition-all">
                Lihat Semua Berita
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>
