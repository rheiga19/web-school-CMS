<div class="container mx-auto px-4 py-8">
    <h2 class="text-3xl font-bold text-center mb-8">Prestasi Kami</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($gallery as $item)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <img src="{{ $item->image }}" 
                     alt="{{ $item->title }}" 
                     class="w-full h-48 object-cover">
                
                <div class="p-4">
                    <h3 class="text-xl font-semibold mb-2">{{ $item->title }}</h3>
                    <p class="text-gray-600">{{ $item->description }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500">
                Belum ada data prestasi yang ditampilkan
            </div>
        @endforelse
    </div>
</div>
