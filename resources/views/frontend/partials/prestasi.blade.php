<section class="py-6 md:py-12 bg-gradient-to-b from-white via-gray-50 to-white">
    <div class="container mx-auto px-3 md:px-4">
        <div class="text-center mb-10">
            <span class="text-red-600 font-medium mb-2 block">Our Achievements</span>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Prestasi Kami</h2>
            <div class="h-1 w-20 bg-gradient-to-r from-red-500 to-red-600 rounded-full mx-auto mt-4"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
            @forelse($gallery->sortByDesc('created_at')->take(3) as $item)
                <div class="group cursor-pointer" onclick="openPrestasiModal('{{ $item->id }}')">
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                        <div class="relative aspect-[4/3]">
                            <div class="absolute inset-0 flex items-center justify-center bg-gray-50">
                                <img src="{{ $item->image }}" 
                                     alt="{{ $item->title }}" 
                                     class="w-full h-full object-cover">
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300"></div>
                        </div>
                        <div class="p-4">
                            <h3 class="text-lg font-bold text-gray-800 group-hover:text-red-600 transition-colors">
                                {{ $item->title }}
                            </h3>
                            <p class="text-gray-600 mt-2 text-sm line-clamp-2">{{ $item->description }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="bg-white rounded-2xl p-10 text-center shadow-sm">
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

    <!-- Modal section only -->
<div id="prestasiModal" class="fixed inset-0 bg-black/90 z-50 hidden items-center justify-center p-4">
    <div class="relative w-full max-w-2xl mx-auto"> <!-- Adjusted width -->
        <div class="bg-white rounded-xl overflow-hidden">
            <div class="relative aspect-[4/3]"> <!-- Match grid aspect ratio -->
                <img id="modalPrestasiImage" 
                     src="" 
                     alt="" 
                     class="w-full h-full object-contain bg-gray-50">
                <div class="absolute bottom-0 left-0 right-0 p-4 bg-gradient-to-t from-black/70 to-transparent">
                    <h3 id="modalPrestasiTitle" class="text-lg md:text-xl font-semibold text-white"></h3>
                    <p id="modalPrestasiDescription" class="text-sm text-white/90 mt-1"></p>
                    <p id="modalPrestasiDate" class="text-xs text-white/80 mt-1"></p>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <button onclick="prevPrestasi()" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-12 text-white hover:text-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>

        <button onclick="nextPrestasi()" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-12 text-white hover:text-gray-300">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        <!-- Close Button -->
        <button onclick="closePrestasiModal()" class="absolute -top-8 right-0 text-white hover:text-gray-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>


    <script>
        let currentPrestasiIndex = 0;
        const prestasiGallery = @json($gallery);

        function openPrestasiModal(id) {
            currentPrestasiIndex = prestasiGallery.findIndex(item => item.id == id);
            updatePrestasiModalContent();
            document.getElementById('prestasiModal').classList.remove('hidden');
            document.getElementById('prestasiModal').classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function updatePrestasiModalContent() {
            const item = prestasiGallery[currentPrestasiIndex];
            document.getElementById('modalPrestasiImage').src = item.image;
            document.getElementById('modalPrestasiTitle').textContent = item.title;
            document.getElementById('modalPrestasiDescription').textContent = item.description;
            document.getElementById('modalPrestasiDate').textContent = item.created_at;
        }

        function nextPrestasi() {
            currentPrestasiIndex = (currentPrestasiIndex + 1) % prestasiGallery.length;
            updatePrestasiModalContent();
        }

        function prevPrestasi() {
            currentPrestasiIndex = (currentPrestasiIndex - 1 + prestasiGallery.length) % prestasiGallery.length;
            updatePrestasiModalContent();
        }

        function closePrestasiModal() {
            document.getElementById('prestasiModal').classList.add('hidden');
            document.getElementById('prestasiModal').classList.remove('flex');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('keydown', function(e) {
            if (document.getElementById('prestasiModal').classList.contains('flex')) {
                if (e.key === 'ArrowRight') nextPrestasi();
                if (e.key === 'ArrowLeft') prevPrestasi();
                if (e.key === 'Escape') closePrestasiModal();
            }
        });

        document.getElementById('prestasiModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closePrestasiModal();
            }
        });
    </script>
</section>
