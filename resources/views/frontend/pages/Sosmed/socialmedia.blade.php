@extends('layouts.app')

@section('title', 'Sosial Media - Yayasan Lembaga Guna Cipta')

@section('content')
<div class="bg-slate-50 min-h-screen">
    <section class="relative isolate overflow-hidden bg-slate-950 py-16 sm:py-20 lg:py-24">
        <div class="absolute inset-0 bg-gradient-to-br from-red-950 via-slate-950 to-slate-900"></div>
        <div class="absolute -left-20 top-[-120px] h-72 w-72 rounded-full border border-white/10"></div>
        <div class="absolute -right-28 bottom-[-180px] h-96 w-96 rounded-full border-[60px] border-red-700/10"></div>

        <div class="relative mx-auto max-w-7xl px-4 text-center sm:px-6 lg:px-8">
            <span class="inline-flex items-center rounded-full border border-red-300/20 bg-red-500/10 px-4 py-2 text-xs font-semibold uppercase tracking-[0.22em] text-red-100">
                Terhubung Bersama Kami
            </span>
            <h1 class="mt-5 text-3xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl">
                Sosial Media Guna Cipta
            </h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">
                Temukan kabar terbaru, kegiatan peserta didik, dan dokumentasi sekolah melalui kanal resmi kami.
            </p>
        </div>
    </section>

    <main class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8 lg:pb-24">
        <section class="-mt-8 sm:-mt-10" aria-label="Kanal sosial media">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-3">
                @forelse($sosmeds as $sosmed)
                    @php
                        $icon = strtolower($sosmed->icon ?? '');
                        $name = strtolower($sosmed->name ?? '');
                        $host = parse_url($sosmed->url, PHP_URL_HOST);
                        $handle = ltrim((string) parse_url($sosmed->url, PHP_URL_PATH), '/');

                        if (str_contains($icon, 'instagram') || str_contains($name, 'instagram')) {
                            $accent = 'from-pink-500 via-red-500 to-orange-400';
                            $textAccent = 'text-pink-600';
                        } elseif (str_contains($icon, 'facebook') || str_contains($name, 'facebook')) {
                            $accent = 'from-blue-600 to-blue-700';
                            $textAccent = 'text-blue-600';
                        } elseif (str_contains($icon, 'youtube') || str_contains($name, 'youtube')) {
                            $accent = 'from-red-600 to-red-700';
                            $textAccent = 'text-red-600';
                        } elseif (str_contains($icon, 'x-twitter') || str_contains($icon, 'twitter') || str_contains($name, 'twitter')) {
                            $accent = 'from-slate-800 to-slate-950';
                            $textAccent = 'text-slate-800';
                        } elseif (str_contains($icon, 'tiktok') || str_contains($name, 'tiktok')) {
                            $accent = 'from-slate-900 to-slate-700';
                            $textAccent = 'text-slate-900';
                        } else {
                            $accent = 'from-red-600 to-red-800';
                            $textAccent = 'text-red-700';
                        }
                    @endphp

                    <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_12px_35px_-18px_rgba(15,23,42,.30)] transition duration-300 hover:-translate-y-1 hover:border-red-200 hover:shadow-[0_18px_45px_-18px_rgba(127,29,29,.35)]">
                        <div class="h-1.5 w-full bg-gradient-to-r {{ $accent }}"></div>
                        <div class="p-5 sm:p-6">
                            <div class="flex items-center gap-4">
                                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $accent }} shadow-lg shadow-slate-900/10">
                                    <i class="{{ $sosmed->icon ?: 'fas fa-share-nodes' }} text-xl text-white"></i>
                                </div>
                                <div class="min-w-0">
                                    <h2 class="truncate text-lg font-bold text-slate-900 sm:text-xl">{{ $sosmed->name }}</h2>
                                    <p class="mt-1 truncate text-sm text-slate-500">{{ $handle ?: $host }}</p>
                                </div>
                            </div>

                            <p class="mt-5 min-h-[72px] text-sm leading-6 text-slate-600">
                                Ikuti <strong class="font-semibold text-slate-800">{{ $sosmed->name }}</strong> untuk mendapatkan informasi kegiatan, prestasi, dan perkembangan terbaru Guna Cipta.
                            </p>

                            <a href="{{ $sosmed->url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="Kunjungi {{ $sosmed->name }}"
                               class="mt-5 flex min-h-12 w-full items-center justify-between rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-700 transition group-hover:border-red-100 group-hover:bg-red-50 {{ $textAccent }}">
                                <span>Kunjungi kanal</span>
                                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 transition group-hover:translate-x-1 group-hover:bg-white">
                                    <i class="fas fa-arrow-right text-xs"></i>
                                </span>
                            </a>
                        </div>
                    </article>
                @empty
                    @php
                        $defaultChannels = [
                            ['name' => 'Instagram', 'handle' => '@ylpgunacipta', 'url' => 'https://www.instagram.com/ylpgunacipta/', 'icon' => 'fab fa-instagram', 'accent' => 'from-pink-500 via-red-500 to-orange-400', 'text' => 'text-pink-600'],
                            ['name' => 'Facebook', 'handle' => 'Guna Cipta', 'url' => 'https://facebook.com/gunacipta', 'icon' => 'fab fa-facebook-f', 'accent' => 'from-blue-600 to-blue-700', 'text' => 'text-blue-600'],
                            ['name' => 'YouTube', 'handle' => '@officialgunacipta', 'url' => 'https://www.youtube.com/@officialgunacipta', 'icon' => 'fab fa-youtube', 'accent' => 'from-red-600 to-red-700', 'text' => 'text-red-600'],
                        ];
                    @endphp

                    @foreach($defaultChannels as $channel)
                        <article class="group relative overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_12px_35px_-18px_rgba(15,23,42,.30)] transition duration-300 hover:-translate-y-1 hover:border-red-200">
                            <div class="h-1.5 w-full bg-gradient-to-r {{ $channel['accent'] }}"></div>
                            <div class="p-5 sm:p-6">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $channel['accent'] }} shadow-lg">
                                        <i class="{{ $channel['icon'] }} text-xl text-white"></i>
                                    </div>
                                    <div>
                                        <h2 class="text-lg font-bold text-slate-900 sm:text-xl">{{ $channel['name'] }}</h2>
                                        <p class="mt-1 text-sm text-slate-500">{{ $channel['handle'] }}</p>
                                    </div>
                                </div>
                                <p class="mt-5 min-h-[72px] text-sm leading-6 text-slate-600">
                                    Ikuti kanal {{ $channel['name'] }} Guna Cipta untuk mendapatkan informasi kegiatan, prestasi, dan perkembangan terbaru sekolah.
                                </p>
                                <a href="{{ $channel['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-5 flex min-h-12 w-full items-center justify-between rounded-xl border border-slate-200 px-4 text-sm font-bold text-slate-700 transition group-hover:border-red-100 group-hover:bg-red-50 {{ $channel['text'] }}">
                                    <span>Kunjungi kanal</span>
                                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 transition group-hover:translate-x-1 group-hover:bg-white">
                                        <i class="fas fa-arrow-right text-xs"></i>
                                    </span>
                                </a>
                            </div>
                        </article>
                    @endforeach
                @endforelse
            </div>
        </section>

        @if(!empty($latestVideo) || (!empty($instagramPosts) && count($instagramPosts) > 0))
            <section class="mt-14 sm:mt-16" aria-label="Konten unggulan">
                <div class="mb-7 text-center">
                    <span class="text-xs font-bold uppercase tracking-[0.22em] text-red-600">Update Terbaru</span>
                    <h2 class="mt-2 text-2xl font-bold text-slate-900 sm:text-3xl">Konten Unggulan</h2>
                </div>

                <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
                    @if(!empty($latestVideo))
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="aspect-video bg-slate-950">
                                <iframe class="h-full w-full"
                                        src="https://www.youtube.com/embed/{{ $latestVideo }}"
                                        title="Video terbaru Guna Cipta"
                                        loading="lazy"
                                        allowfullscreen></iframe>
                            </div>
                            <div class="p-5 sm:p-6">
                                <h3 class="text-lg font-bold text-slate-900">Video Terbaru</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Tonton dokumentasi kegiatan dan informasi terbaru dari Guna Cipta.</p>
                            </div>
                        </article>
                    @endif

                    @if(!empty($instagramPosts) && count($instagramPosts) > 0)
                        <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                            <div class="grid grid-cols-2 gap-1 bg-slate-100">
                                @foreach(array_slice($instagramPosts, 0, 4) as $post)
                                    <img src="{{ $post }}"
                                         class="aspect-square h-full w-full object-cover"
                                         alt="Sorotan Instagram Guna Cipta"
                                         loading="lazy">
                                @endforeach
                            </div>
                            <div class="p-5 sm:p-6">
                                <h3 class="text-lg font-bold text-slate-900">Sorotan Instagram</h3>
                                <p class="mt-2 text-sm leading-6 text-slate-600">Momen dan kegiatan sekolah yang dibagikan melalui Instagram.</p>
                            </div>
                        </article>
                    @endif
                </div>
            </section>
        @endif
    </main>
</div>
@endsection
