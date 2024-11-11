<section class="py-16 bg-white mb-16">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Berita Terkini</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($blogs as $blog)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="aspect-w-16 aspect-h-9">
                        <img src="{{ $blog->image }}" 
                             alt="{{ $blog->title }}" 
                             class="w-full h-full object-contain">
                    </div>
                    <div class="p-6">
                        <div class="flex items-center mb-2">
                            <span class="text-sm text-gray-500">
                                {{ $blog->created_at->format('d M Y') }}
                            </span>
                            <span class="mx-2 text-gray-500">•</span>
                            <span class="text-sm text-red-500">
                                {{ $blog->category }}
                            </span>
                        </div>
                        <h3 class="text-xl font-semibold mb-2 line-clamp-2">{{ $blog->title }}</h3>
                        <div class="text-gray-600 mb-4 line-clamp-3">
                            {!! strip_tags($blog->description) !!}
                        </div>
                        <div class="flex justify-end">
                            <a href="{{ route('blog.show', $blog->slug) }}" 
                               class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-lg shadow-red-500/50 dark:shadow-lg dark:shadow-red-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                Baca Selengkapnya
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center text-gray-500">
                    Belum ada artikel yang tersedia
                </div>
            @endforelse
        </div>
        <div class="text-center mt-12">
            <a href="{{ route('blog') }}" 
               class="text-white bg-gradient-to-r from-red-400 via-red-500 to-red-600 hover:bg-gradient-to-br focus:ring-4 focus:outline-none focus:ring-red-300 dark:focus:ring-red-800 shadow-lg shadow-red-500/50 dark:shadow-lg dark:shadow-red-800/80 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                Lihat Semua Berita
            </a>
        </div>
    </div>
</section>
