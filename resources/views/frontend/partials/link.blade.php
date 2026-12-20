<section class="bg-slate-50 py-12 sm:py-16">
    <div class="container mx-auto px-4 sm:px-6">
        <div class="text-center mb-8 sm:mb-10">
            <span class="text-red-600 text-xs font-bold uppercase tracking-[0.22em]">Akses Cepat</span>
            <h2 class="mt-2 text-2xl md:text-3xl font-bold text-slate-900">Link Terkait</h2>
            <div class="h-1 w-16 bg-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-4 justify-items-center gap-4 max-w-4xl mx-auto sm:flex sm:flex-wrap sm:justify-center sm:gap-5">
            @forelse($linkTerkaits as $link)
                <a href="{{ $link->url }}" 
                   class="flex h-16 w-16 items-center justify-center rounded-2xl border border-slate-200 bg-white p-2 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-lg sm:h-20 sm:w-20"
                   target="_blank"
                   rel="noopener noreferrer">
                    <img src="{{ $link->image }}" 
                         alt="{{ $link->nama }}" 
                         class="h-full w-full object-contain"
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
