@if(isset($extracurriculars) && $extracurriculars->isNotEmpty())
    <section class="bg-white py-14 sm:py-18 md:py-20" aria-labelledby="extracurricular-heading">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto mb-9 max-w-2xl text-center sm:mb-12">
                <span class="text-xs font-bold uppercase tracking-[0.22em] text-red-600">Berkembang Bersama</span>
                <h2 id="extracurricular-heading" class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl md:text-4xl">Kegiatan Ekstrakurikuler</h2>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">Temukan minat, kembangkan bakat, dan belajar berkolaborasi melalui kegiatan pilihan.</p>
                <div class="mx-auto mt-4 h-1 w-16 rounded-full bg-red-600"></div>
            </div>

            @foreach($extracurriculars->groupBy('category') as $category => $items)
                <div class="{{ !$loop->first ? 'mt-10 sm:mt-12' : '' }}">
                    <div class="mb-4 flex items-center gap-3">
                        <span class="h-6 w-1 rounded-full bg-red-600"></span>
                        <h3 class="text-lg font-bold text-slate-800 sm:text-xl">{{ $category }}</h3>
                    </div>
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                        @foreach($items as $item)
                            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-xl">
                                @if($item->image)
                                    <div class="aspect-[16/9] overflow-hidden bg-slate-100">
                                        <img src="{{ asset($item->image) }}" alt="{{ $item->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                                    </div>
                                @else
                                    <div class="flex aspect-[16/9] items-center justify-center bg-gradient-to-br from-red-50 to-slate-100">
                                        <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-2xl text-red-700 shadow-sm">
                                            <i class="fas fa-people-group"></i>
                                        </span>
                                    </div>
                                @endif
                                <div class="p-5">
                                    <span class="inline-flex rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">{{ $category }}</span>
                                    <h4 class="mt-3 text-lg font-bold text-slate-900">{{ $item->name }}</h4>
                                    @if($item->description)
                                        <p class="mt-2 text-sm leading-6 text-slate-600">{{ $item->description }}</p>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
