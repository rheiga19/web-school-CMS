<section class="py-8 md:py-16 bg-gradient-to-br from-slate-50 via-white to-gray-50 relative overflow-hidden">
    <!-- Background decoration -->
    <div class="absolute top-0 right-0 w-72 h-72 bg-gradient-to-bl from-red-100/30 to-transparent rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-gradient-to-tr from-blue-50/20 to-transparent rounded-full blur-3xl"></div>
    
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <!-- Header Section -->
        <div class="text-center mb-12 md:mb-16">
            <div class="inline-flex items-center justify-center px-4 py-2 bg-red-50 rounded-full mb-4">
                <span class="text-red-600 font-semibold text-sm tracking-wide uppercase">Latest News</span>
            </div>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-4">
                Berita <span class="text-red-600">Terkini</span>
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto mb-6">
                Ikuti perkembangan terbaru dan informasi penting dari Yayasan Lembaga Guna Cipta
            </p>
            <div class="h-1 w-24 bg-gradient-to-r from-red-500 via-red-600 to-red-700 rounded-full mx-auto"></div>
        </div>

        <!-- Blog Grid - 4 Columns -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 lg:gap-6 max-w-7xl mx-auto">
            @forelse($blogs as $blog)
                <article class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100/50 backdrop-blur-sm">
                    <!-- Image Container -->
                    <div class="relative overflow-hidden">
                        <div class="aspect-[16/10] bg-gradient-to-br from-gray-100 to-gray-200">
                            <img src="{{ $blog->image }}" 
                                 alt="{{ $blog->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                 loading="lazy">
                        </div>
                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        
                        <!-- Category badge -->
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center px-2 py-1 bg-red-600/90 backdrop-blur-sm text-white text-xs font-semibold rounded-full">
                                {{ $blog->category }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-4 lg:p-5">
                        <!-- Meta info -->
                        <div class="flex items-center gap-2 mb-3">
                            <div class="flex items-center text-gray-500 text-xs">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                {{ $blog->created_at->format('d M Y') }}
                            </div>
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg lg:text-xl font-bold mb-2 text-gray-900 group-hover:text-red-600 transition-colors duration-300 line-clamp-2 leading-tight">
                            {{ $blog->title }}
                        </h3>
                        
                        <!-- Description -->
                        <p class="text-gray-600 text-sm mb-4 line-clamp-2 leading-relaxed">
                            {!! strip_tags($blog->description) !!}
                        </p>

                        <!-- Read more button -->
                        <a href="{{ route('blog.show', $blog->slug) }}" 
                           class="group/btn inline-flex items-center justify-center w-full px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-medium text-sm rounded-xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-red-200">
                            <span>Baca Selengkapnya</span>
                            <svg class="w-3 h-3 ml-2 group-hover/btn:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </article>
            @empty
                <!-- Empty state -->
                <div class="col-span-full">
                    <div class="bg-white rounded-3xl p-12 lg:p-16 text-center shadow-lg border border-gray-100">
                        <div class="w-20 h-20 bg-gradient-to-br from-red-100 to-red-200 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Belum Ada Artikel</h3>
                        <p class="text-gray-500 text-lg mb-2">Belum ada artikel yang tersedia saat ini</p>
                        <p class="text-gray-400">Artikel menarik akan segera hadir untuk Anda</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- View all button -->
        <div class="text-center mt-12 lg:mt-16">
            <a href="{{ route('blog') }}" 
               class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-2xl transition-all duration-300 transform hover:scale-105 focus:outline-none focus:ring-4 focus:ring-red-200 shadow-lg hover:shadow-xl">
                <span class="text-lg">Lihat Semua Berita</span>
                <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<!-- Add custom CSS for better mobile experience -->
<style>
    @media (max-width: 640px) {
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    }
    
    /* Smooth scroll behavior */
    html {
        scroll-behavior: smooth;
    }
    
    /* Better touch targets for mobile */
    @media (max-width: 768px) {
        .group {
            margin-bottom: 1rem;
        }
        
        .group:last-child {
            margin-bottom: 0;
        }
    }
    
    /* Loading animation for images */
    img[loading="lazy"] {
        transition: opacity 0.3s;
    }
    
    img[loading="lazy"]:not([src]) {
        opacity: 0;
    }
    
    /* Ensure consistent card heights in 4-column layout */
    @media (min-width: 1024px) {
        .grid-cols-4 > article {
            height: fit-content;
        }
    }
</style>
