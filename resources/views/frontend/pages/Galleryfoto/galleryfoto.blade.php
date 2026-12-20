@extends('layouts.app')

@section('title', 'Galeri Foto - Yayasan Lembaga Guna Cipta')

@section('content')
<div class="min-h-screen bg-slate-50">
    <section class="relative overflow-hidden bg-slate-950 py-12 sm:py-16 lg:py-20">
        <div class="absolute inset-0 bg-gradient-to-br from-red-950 via-slate-950 to-slate-900"></div>
        <div class="absolute -left-24 top-[-150px] h-80 w-80 rounded-full border border-white/10"></div>
        <div class="absolute -right-20 bottom-[-190px] h-96 w-96 rounded-full border-[55px] border-red-700/10"></div>

        <div class="relative mx-auto max-w-7xl px-3 text-center sm:px-6 lg:px-8">
            <span class="inline-flex rounded-full border border-red-300/20 bg-red-500/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.22em] text-red-100">
                Dokumentasi Sekolah
            </span>
            <h1 class="mt-4 text-2xl font-bold leading-tight tracking-tight text-white sm:mt-5 sm:text-5xl">Galeri Foto Guna Cipta</h1>
            <p class="mx-auto mt-4 max-w-2xl text-sm leading-6 text-slate-300 sm:text-base">
                Jelajahi momen, kegiatan, dan pencapaian warga sekolah Guna Cipta.
            </p>
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-3 pb-12 sm:px-6 lg:px-8 lg:pb-24">
        @php
            $categories = $gallery->pluck('category')->filter()->unique()->values();
        @endphp

        <section class="relative z-20 -mt-7 sm:-mt-9" aria-label="Filter galeri">
            <div class="mx-auto w-full rounded-2xl border border-slate-200/80 bg-white p-1.5 shadow-lg shadow-slate-900/5 sm:w-fit sm:p-2">
                <div class="flex w-full items-center gap-1.5 overflow-x-auto sm:w-fit" id="galleryFilters">
                    <button type="button"
                            data-filter="all"
                            class="filter-button shrink-0 rounded-xl px-4 py-2.5 text-sm font-bold bg-red-700 text-white shadow-sm transition">
                        Semua
                    </button>
                    @foreach($categories as $category)
                        <button type="button"
                                data-filter="{{ $category }}"
                                class="filter-button shrink-0 rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">
                            {{ ucfirst($category) }}
                        </button>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="mt-8 sm:mt-10" aria-label="Foto galeri">
            @if($gallery->isNotEmpty())
                <div class="grid grid-cols-1 gap-3 gallery-grid sm:grid-cols-2 sm:gap-5 lg:grid-cols-3 xl:grid-cols-4" id="galleryGrid">
                    @foreach($gallery as $item)
                        <button type="button"
                                class="gallery-item group min-w-0 overflow-hidden rounded-xl border border-slate-200/80 bg-white text-left shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-xl hover:shadow-slate-900/10 sm:rounded-2xl"
                                data-category="{{ $item->category }}"
                                data-id="{{ $item->id }}"
                                aria-label="Lihat foto {{ $item->title }}">
                            <div class="relative aspect-square overflow-hidden bg-slate-100">
                                <img src="{{ asset($item->image) }}"
                                     alt="{{ $item->title }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                     loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-950/0 to-slate-950/0 opacity-100 sm:opacity-0 sm:transition-opacity sm:duration-300 sm:group-hover:opacity-100"></div>
                                <span class="absolute right-2 top-2 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-slate-800 shadow-md sm:opacity-0 sm:transition-opacity sm:group-hover:opacity-100">
                                    <i class="fas fa-expand text-xs"></i>
                                </span>
                                <div class="absolute inset-x-0 bottom-0 p-3 text-white sm:p-4">
                                    <p class="mb-1.5 inline-flex max-w-full rounded-full bg-red-600/95 px-2 py-1 text-[10px] font-bold uppercase leading-none tracking-wide text-white shadow-sm">
                                        {{ ucfirst($item->category) }}
                                    </p>
                                    <h2 class="line-clamp-2 text-sm font-bold leading-5 sm:text-base sm:leading-6">{{ $item->title }}</h2>
                                </div>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div id="galleryEmptyFilter" class="hidden rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-16 text-center">
                    <i class="fas fa-images text-3xl text-slate-300"></i>
                    <p class="mt-4 font-semibold text-slate-700">Tidak ada foto pada kategori ini</p>
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-4 py-16 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100">
                        <i class="fas fa-image text-2xl text-slate-400"></i>
                    </div>
                    <h2 class="mt-5 text-lg font-bold text-slate-800">Belum ada foto</h2>
                    <p class="mt-2 text-sm text-slate-500">Dokumentasi terbaru akan segera ditampilkan di sini.</p>
                </div>
            @endif
        </section>
    </main>

    <div id="imageModal"
         class="fixed inset-0 z-[100] hidden bg-slate-950/95 backdrop-blur-sm"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalTitle">
        <div class="flex h-[100dvh] flex-col">
            <header class="flex h-16 shrink-0 items-center justify-between px-3 text-white sm:h-20 sm:px-6">
                <div class="min-w-0 pr-3">
                    <p id="modalCategory" class="text-[11px] font-bold uppercase tracking-[0.18em] text-red-300"></p>
                    <h2 id="modalTitle" class="mt-1 truncate text-sm font-bold sm:text-base"></h2>
                </div>
                <button type="button"
                        id="closeModal"
                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-white/15 bg-white/10 transition hover:bg-white/20"
                        aria-label="Tutup galeri">
                    <i class="fas fa-xmark"></i>
                </button>
            </header>

            <div class="relative flex min-h-0 flex-1 items-center justify-center px-2 sm:px-16">
                <button type="button"
                        id="previousImage"
                        class="absolute left-2 z-10 hidden h-11 w-11 items-center justify-center rounded-full bg-white/90 text-slate-900 shadow-lg sm:flex lg:left-6"
                        aria-label="Foto sebelumnya">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="relative flex h-full w-full items-center justify-center">
                    <div id="modalLoading" class="absolute inset-0 flex items-center justify-center">
                        <div class="h-9 w-9 animate-spin rounded-full border-2 border-white/30 border-t-white"></div>
                    </div>
                    <img id="modalImage"
                         src=""
                         alt=""
                         class="max-h-full max-w-full object-contain opacity-0 transition-opacity duration-300">
                </div>

                <button type="button"
                        id="nextImage"
                        class="absolute right-2 z-10 hidden h-11 w-11 items-center justify-center rounded-full bg-white/90 text-slate-900 shadow-lg sm:flex lg:right-6"
                        aria-label="Foto berikutnya">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="flex min-h-14 shrink-0 items-center justify-between px-3 sm:hidden bg-slate-950/95 text-white">
                <button type="button"
                        id="previousImageMobile"
                        class="flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/10"
                        aria-label="Foto sebelumnya">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <span id="modalCounter" class="text-xs font-semibold tracking-wider text-white/70"></span>
                <button type="button"
                        id="nextImageMobile"
                        class="flex h-11 w-11 items-center justify-center rounded-full border border-white/15 bg-white/10"
                        aria-label="Foto berikutnya">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="mx-auto max-h-[18vh] w-full shrink-0 overflow-y-auto rounded-t-2xl bg-white px-4 py-3 sm:max-h-48 sm:max-w-3xl sm:rounded-2xl sm:mb-5 sm:px-6 sm:py-4">
                <p id="modalDescription" class="text-sm leading-6 text-slate-600"></p>
            </div>
        </div>
    </div>
</div>

<style>
    #galleryFilters {
        scrollbar-width: thin;
        scrollbar-color: #fecaca transparent;
        -webkit-overflow-scrolling: touch;
        scroll-snap-type: x proximity;
    }
    #galleryFilters::-webkit-scrollbar { height: 3px; }
    #galleryFilters::-webkit-scrollbar-thumb { background: #fecaca; border-radius: 999px; }
    .filter-button { scroll-snap-align: start; }
    #imageModal { height: 100vh; height: 100dvh; }
    #modalImage { -webkit-user-drag: none; }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .gallery-item { -webkit-tap-highlight-color: transparent; }
    .gallery-grid { grid-template-columns: repeat(1, minmax(0, 1fr)); }
    @media (min-width: 360px) {
        .gallery-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 640px) {
        .gallery-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (min-width: 1280px) {
        .gallery-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
    @media (max-width: 359px) {
        #galleryFilters { max-width: calc(100vw - 3.5rem); }
    }
    @media (orientation: landscape) and (max-height: 600px) {
        #modalDescription { line-height: 1.35rem; }
    }
    @supports (padding: env(safe-area-inset-bottom)) {
        #modalDescription {
            padding-bottom: calc(.75rem + env(safe-area-inset-bottom));
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const gallery = @json($gallery);
    const modal = document.getElementById('imageModal');
    const modalImage = document.getElementById('modalImage');
    const modalLoading = document.getElementById('modalLoading');
    const modalTitle = document.getElementById('modalTitle');
    const modalCategory = document.getElementById('modalCategory');
    const modalDescription = document.getElementById('modalDescription');
    const modalCounter = document.getElementById('modalCounter');
    let currentIndex = 0;
    let scrollPosition = 0;
    let touchStartX = 0;

    function visibleItems() {
        return Array.from(document.querySelectorAll('.gallery-item'))
            .filter(item => item.dataset.hidden !== 'true');
    }

    function filterGallery(category) {
        let visibleCount = 0;

        document.querySelectorAll('.filter-button').forEach(button => {
            const active = button.dataset.filter === category;
            button.classList.toggle('bg-red-700', active);
            button.classList.toggle('text-white', active);
            button.classList.toggle('shadow-sm', active);
            button.classList.toggle('text-slate-600', !active);
        });

        document.querySelectorAll('.gallery-item').forEach(item => {
            const visible = category === 'all' || item.dataset.category === category;
            item.dataset.hidden = visible ? 'false' : 'true';
            item.classList.toggle('hidden', !visible);
            if (visible) visibleCount++;
        });

        document.getElementById('galleryEmptyFilter').classList.toggle('hidden', visibleCount !== 0);
    }

    document.querySelectorAll('.filter-button').forEach(button => {
        button.addEventListener('click', () => filterGallery(button.dataset.filter));
    });

    function openModal(id) {
        const visible = visibleItems();
        const element = document.querySelector(`.gallery-item[data-id="${id}"]`);
        currentIndex = Math.max(0, visible.indexOf(element));
        showImage();

        scrollPosition = window.scrollY;
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        history.pushState({ galleryModal: true }, '', window.location.href);
    }

    function showImage() {
        const visible = visibleItems();
        if (!visible.length) return;
        currentIndex = (currentIndex + visible.length) % visible.length;

        const element = visible[currentIndex];
        const id = element.dataset.id;
        const item = gallery.find(entry => String(entry.id) === String(id));
        if (!item) return;

        modalLoading.classList.remove('hidden');
        modalImage.classList.add('opacity-0');
        modalTitle.textContent = item.title;
        modalCategory.textContent = item.category ? item.category.toUpperCase() : 'GALERI';
        modalDescription.textContent = item.description || 'Tidak ada deskripsi untuk foto ini.';
        modalCounter.textContent = `${currentIndex + 1} / ${visible.length}`;
        modalImage.alt = item.title;
        modalImage.src = `{{ rtrim(asset(''), '/') }}/` + item.image.replace(/^\/+/, '');
    }

    function closeModal() {
        if (modal.classList.contains('hidden')) return;
        modal.classList.add('hidden');
        document.body.style.overflow = '';
        window.scrollTo(0, scrollPosition);
        if (history.state && history.state.galleryModal) history.back();
    }

    modalImage.addEventListener('load', function () {
        modalLoading.classList.add('hidden');
        modalImage.classList.remove('opacity-0');
    });

    modalImage.addEventListener('error', function () {
        modalLoading.classList.add('hidden');
        modalImage.alt = 'Gambar tidak dapat dimuat';
    });

    document.querySelectorAll('.gallery-item').forEach(item => {
        item.addEventListener('click', () => openModal(item.dataset.id));
    });

    document.getElementById('closeModal').addEventListener('click', closeModal);
    document.getElementById('previousImage').addEventListener('click', () => {
        currentIndex--;
        showImage();
    });
    document.getElementById('nextImage').addEventListener('click', () => {
        currentIndex++;
        showImage();
    });
    document.getElementById('previousImageMobile').addEventListener('click', () => {
        currentIndex--;
        showImage();
    });
    document.getElementById('nextImageMobile').addEventListener('click', () => {
        currentIndex++;
        showImage();
    });

    modal.addEventListener('click', function (event) {
        if (event.target === modal) closeModal();
    });

    modal.addEventListener('touchstart', function (event) {
        touchStartX = event.changedTouches[0].screenX;
    }, { passive: true });

    modal.addEventListener('touchend', function (event) {
        const difference = event.changedTouches[0].screenX - touchStartX;
        if (Math.abs(difference) < 45) return;
        if (difference > 0) {
            currentIndex--;
        } else {
            currentIndex++;
        }
        showImage();
    }, { passive: true });

    document.addEventListener('keydown', function (event) {
        if (modal.classList.contains('hidden')) return;
        if (event.key === 'Escape') closeModal();
        if (event.key === 'ArrowLeft') {
            currentIndex--;
            showImage();
        }
        if (event.key === 'ArrowRight') {
            currentIndex++;
            showImage();
        }
    });

    window.addEventListener('popstate', function () {
        if (!modal.classList.contains('hidden')) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }
    });
});
</script>
@endsection
