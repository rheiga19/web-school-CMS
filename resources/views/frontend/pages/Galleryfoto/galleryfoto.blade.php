@extends('layouts.app')

@section('content')
<div class="bg-slate-50 min-h-screen py-8 md:py-12">
    <!-- Header -->
    <div class="container mx-auto px-4 mb-8 md:mb-12">
        <h1 class="text-2xl md:text-4xl font-bold text-center text-slate-800 mb-4">Gallery Guci</h1>
        <div class="w-16 md:w-20 h-1 bg-red-600 mx-auto mb-4"></div>
    </div>

    <!-- Category Filters -->
    <div class="container mx-auto px-4 mb-6 md:mb-8">
        <div class="flex flex-wrap justify-center gap-2 md:gap-4">
            <button 
                onclick="filterGallery('all')" 
                class="filter-btn active px-3 md:px-6 py-2 text-sm md:text-base rounded-lg transition-all duration-300 bg-red-600 text-white hover:bg-red-700">
                All
            </button>
            @foreach($gallery->pluck('category')->unique() as $category)
                <button 
                    onclick="filterGallery('{{ $category }}')" 
                    class="filter-btn px-3 md:px-6 py-2 text-sm md:text-base rounded-lg transition-all duration-300 bg-white text-slate-700 hover:bg-red-600 hover:text-white border border-gray-200">
                    {{ ucfirst($category) }}
                </button>
            @endforeach
        </div>
    </div>

    <!-- Grid Layout - Max 4 columns -->
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-6">
            @foreach($gallery as $item)
                <div class="group cursor-pointer gallery-item" data-category="{{ $item->category }}" onclick="openModal('{{ $item->id }}')">
                    <div class="relative bg-white rounded-lg md:rounded-xl overflow-hidden shadow-sm group-hover:shadow-xl transition-all duration-300">
                        <div class="aspect-square relative overflow-hidden">
                            <img src="{{ asset($item->image) }}" 
                                 alt="{{ $item->title }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                 loading="lazy">
                        </div>
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <div class="absolute bottom-0 p-2 md:p-4 w-full">
                                <h3 class="text-white font-medium text-sm md:text-base line-clamp-2">{{ $item->title }}</h3>
                                <p class="text-white/80 text-xs md:text-sm mt-1">{{ ucfirst($item->category) }}</p>
                            </div>
                        </div>
                        <!-- Mobile tap indicator -->
                        <div class="absolute top-2 right-2 md:hidden">
                            <div class="bg-black/50 rounded-full p-1">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Empty state -->
        @if($gallery->isEmpty())
            <div class="text-center py-12">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-gray-500 text-lg">Belum ada foto dalam gallery</p>
            </div>
        @endif
    </div>

    <!-- Modal - Optimized for Android -->
    <div id="imageModal" class="fixed inset-0 bg-black/90 z-50 hidden">
        <div class="h-full flex flex-col">
            <!-- Header with close button -->
            <div class="flex justify-between items-center p-4 text-white">
                <h3 id="modalTitle" class="text-lg font-semibold truncate pr-4"></h3>
                <button onclick="closeModal()" class="flex-shrink-0 p-2 hover:bg-white/20 rounded-full transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <!-- Image container -->
            <div class="flex-1 relative overflow-hidden px-4">
                <div class="h-full flex items-center justify-center">
                    <img id="modalImage" src="" alt="" class="max-w-full max-h-full object-contain rounded-lg">
                    <!-- Loading spinner -->
                    <div id="modalLoading" class="absolute inset-0 flex items-center justify-center">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white"></div>
                    </div>
                </div>
            </div>
            
            <!-- Scrollable description section -->
            <div class="bg-white max-h-48 overflow-y-auto">
                <div class="p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="bg-red-100 text-red-600 px-2 py-1 rounded-full text-xs font-medium" id="modalCategory"></span>
                    </div>
                    <div class="text-gray-700 text-sm leading-relaxed" id="modalDescription"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Line clamp utility */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Smooth transitions for images */
.gallery-item img {
    transition: transform 0.3s ease;
}

/* Modal improvements for Android */
#imageModal {
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}

/* Touch improvements for Android */
.gallery-item {
    touch-action: manipulation;
    -webkit-tap-highlight-color: transparent;
}

.gallery-item:active {
    transform: scale(0.98);
    transition: transform 0.1s ease;
}

/* Custom scrollbar for description */
.overflow-y-auto::-webkit-scrollbar {
    width: 4px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 2px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #a1a1a1;
}

/* Prevent text selection on buttons */
.filter-btn {
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

/* Android specific optimizations */
@media screen and (max-width: 768px) {
    /* Prevent zoom on input focus */
    input, select, textarea {
        font-size: 16px;
    }
    
    /* Better touch targets */
    .gallery-item {
        min-height: 44px;
    }
    
    /* Optimize modal for small screens */
    #imageModal .bg-white {
        border-radius: 16px 16px 0 0;
    }
}

/* Landscape orientation adjustments */
@media screen and (orientation: landscape) and (max-height: 600px) {
    #imageModal .max-h-48 {
        max-height: 30vh;
    }
}
</style>

<script>
function filterGallery(category) {
    // Update active button state
    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.classList.remove('bg-red-600', 'text-white');
        btn.classList.add('bg-white', 'text-slate-700', 'border', 'border-gray-200');
    });
    event.target.classList.remove('bg-white', 'text-slate-700', 'border', 'border-gray-200');
    event.target.classList.add('bg-red-600', 'text-white');

    // Filter gallery items
    const items = document.querySelectorAll('.gallery-item');
    items.forEach((item) => {
        if (category === 'all' || item.dataset.category === category) {
            item.style.display = 'block';
            item.style.opacity = '1';
            item.style.transform = 'translateY(0)';
        } else {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            setTimeout(() => {
                item.style.display = 'none';
            }, 300);
        }
    });
}

function openModal(id) {
    const gallery = @json($gallery);
    const item = gallery.find(item => item.id == id);
    
    if (!item) return;
    
    // Show modal
    const modal = document.getElementById('imageModal');
    modal.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    
    // Show loading state
    document.getElementById('modalLoading').style.display = 'flex';
    
    // Set content
    const modalImage = document.getElementById('modalImage');
    modalImage.onload = function() {
        document.getElementById('modalLoading').style.display = 'none';
    };
    
    modalImage.onerror = function() {
        document.getElementById('modalLoading').innerHTML = '<p class="text-white">Gagal memuat gambar</p>';
    };
    
    modalImage.src = '{{ asset("") }}' + item.image;
    document.getElementById('modalTitle').textContent = item.title;
    document.getElementById('modalCategory').textContent = ucfirst(item.category);
    
    // Handle description with proper formatting
    const description = item.description || 'Tidak ada deskripsi tersedia.';
    document.getElementById('modalDescription').innerHTML = description.replace(/\n/g, '<br>');
}

function closeModal() {
    const modal = document.getElementById('imageModal');
    modal.classList.add('hidden');
    document.body.style.overflow = 'auto';
    
    // Reset loading state
    document.getElementById('modalLoading').style.display = 'flex';
    document.getElementById('modalLoading').innerHTML = '<div class="animate-spin rounded-full h-8 w-8 border-b-2 border-white"></div>';
}

function ucfirst(str) {
    if (!str) return '';
    return str.charAt(0).toUpperCase() + str.slice(1);
}

// Close modal when clicking outside image
document.getElementById('imageModal').addEventListener('click', function(e) {
    if (e.target === this || (!e.target.closest('img') && !e.target.closest('.bg-white'))) {
        closeModal();
    }
});

// Close modal with ESC key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Handle Android back button
window.addEventListener('popstate', function(e) {
    if (!document.getElementById('imageModal').classList.contains('hidden')) {
        closeModal();
        history.pushState(null, null, window.location.href);
    }
});

// Prevent body scroll when modal is open (iOS Safari fix)
let scrollPosition = 0;
function preventBodyScroll() {
    scrollPosition = window.pageYOffset;
    document.body.style.position = 'fixed';
    document.body.style.top = `-${scrollPosition}px`;
    document.body.style.width = '100%';
}

function restoreBodyScroll() {
    document.body.style.position = '';
    document.body.style.top = '';
    document.body.style.width = '';
    window.scrollTo(0, scrollPosition);
}

// Update modal functions to use scroll prevention
const originalOpenModal = openModal;
const originalCloseModal = closeModal;

openModal = function(id) {
    preventBodyScroll();
    history.pushState(null, null, window.location.href);
    originalOpenModal(id);
};

closeModal = function() {
    restoreBodyScroll();
    originalCloseModal();
};

// Optimize for Android performance
document.addEventListener('DOMContentLoaded', function() {
    // Add hardware acceleration to gallery items
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach(item => {
        item.style.transform = 'translateZ(0)';
    });
    
    // Preload first few images
    const images = document.querySelectorAll('.gallery-item img');
    const firstImages = Array.from(images).slice(0, 6);
    firstImages.forEach(img => {
        const preloadImg = new Image();
        preloadImg.src = img.src;
    });
});
</script>
@endsection
