@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-12">
    <!-- Header -->
    <div class="container mx-auto px-4 mb-12">
        <h1 class="text-4xl font-bold text-center text-slate-800 mb-4">Gallery Guci</h1>
        <div class="w-20 h-1 bg-res-600 mx-auto mb-4"></div>
    </div>

    <!-- Category Filters -->
    <div class="container mx-auto px-4 mb-8">
        <div class="flex flex-wrap justify-center gap-4">
            <button 
                onclick="filterGallery('all')" 
                class="filter-btn active px-6 py-2 rounded-lg transition-all duration-300 bg-red-600 text-white hover:bg-red-700">
                All
            </button>
            @foreach($gallery->pluck('category')->unique() as $category)
                <button 
                    onclick="filterGallery('{{ $category }}')" 
                    class="filter-btn px-6 py-2 rounded-lg transition-all duration-300 bg-white text-slate-700 hover:bg-red-600 hover:text-white">
                    {{ ucfirst($category) }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Grid Layout -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($gallery as $item)
                <div class="group cursor-pointer gallery-item" data-category="{{ $item->category }}" onclick="openModal('{{ $item->id }}')">
                    <div class="relative bg-white rounded-xl overflow-hidden shadow-sm group-hover:shadow-xl transition-all duration-300">
                        <div class="aspect-square">
                            <img src="{{ asset($item->image) }}" 
                                 alt="{{ $item->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <div class="absolute bottom-0 p-4 w-full">
                                <h3 class="text-white font-medium">{{ $item->title }}</h3>
                                <p class="text-white/80 text-sm">{{ ucfirst($item->category) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal -->
    <div id="imageModal" class="fixed inset-0 bg-black/80 z-50 hidden items-center justify-center">
        <div class="relative max-w-4xl w-full mx-4">
            <button onclick="closeModal()" class="absolute -top-10 right-0 text-white hover:text-gray-300">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <div class="bg-white rounded-xl overflow-hidden">
                <img id="modalImage" src="" alt="" class="w-full h-auto">
                <div class="p-4">
                    <h3 id="modalTitle" class="text-xl font-semibold"></h3>
                    <p id="modalCategory" class="text-gray-600 mt-1"></p>
                    <p id="modalDescription" class="text-gray-700 mt-2"></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterGallery(category) {
    // Update active button state
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-red-600', 'text-white');
        btn.classList.add('bg-white', 'text-slate-700');
    });
    event.target.classList.remove('bg-white', 'text-slate-700');
    event.target.classList.add('bg-red-600', 'text-white');

    // Filter gallery items
    const items = document.querySelectorAll('.gallery-item');
    items.forEach(item => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

function openModal(id) {
    const gallery = @json($gallery);
    const item = gallery.find(item => item.id == id);
    
    document.getElementById('modalImage').src = item.image;
    document.getElementById('modalTitle').textContent = item.title;
    document.getElementById('modalCategory').textContent = ucfirst(item.category);
    document.getElementById('modalDescription').textContent = item.description || '';
    
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('imageModal').classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.getElementById('imageModal').classList.remove('flex');
    document.body.style.overflow = 'auto';
}

function ucfirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Close modal when clicking outside
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});
</script>
@endsection
