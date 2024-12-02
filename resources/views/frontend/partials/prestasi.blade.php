<div class="container mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold text-center mb-12 text-gray-800">Prestasi Kami</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($gallery as $item)
            <div class="bg-white rounded-xl shadow-lg overflow-hidden transform transition-all duration-300 hover:shadow-xl hover:-translate-y-1">
                <div class="aspect-w-16 aspect-h-9">
                    <img src="{{ $item->image }}" 
                         alt="{{ $item->title }}" 
                         class="w-full h-full object-contain"
                         loading="lazy">
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-3">{{ $item->title }}</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $item->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">Belum ada data prestasi yang ditampilkan</p>
            </div>
        @endforelse
    </div>
</div>
