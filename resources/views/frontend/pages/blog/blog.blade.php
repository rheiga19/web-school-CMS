@extends('layouts.app')

@section('content')
<div class="bg-slate-50">
    <div class="container mx-auto px-4 py-12">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - Coming Soon -->
            <div class="lg:w-2/3">
                <div class="h-full flex items-center justify-center">
                    <div class="text-center">
                        <h1 class="text-6xl font-bold text-slate-800 mb-4">Coming Soon</h1>
                        <p class="text-xl text-slate-600">Our blog content will be available shortly.</p>
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="lg:w-1/3 space-y-8 mb-12">
                <!-- Kepala Sekolah Card -->
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="p-6">
                        <h2 class="text-xl font-bold mb-4 text-slate-800">Kepala Sekolah</h2>
                        <div class="text-center">
                            <img src="https://fakeimg.pl/600x400?text=image" alt="Kepala Sekolah" class="w-40 h-40 rounded-full mx-auto mb-4 object-cover">
                            <h3 class="font-bold text-lg text-slate-800">Nama Kepala Sekolah</h3>
                            <p class="text-slate-600 text-sm mt-2">Periode: 2020 - Sekarang</p>
                            <p class="text-slate-600 mt-4">Short bio or quote from the principal goes here.</p>
                        </div>
                    </div>
                </div>

                <!-- Categories Card -->
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300">
                    <div class="p-6">
                        <h2 class="text-xl font-bold mb-4 text-slate-800">Categories</h2>
                        <div class="space-y-3">
                            <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 transition">
                                <span class="text-slate-700">News</span>
                                <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded">24</span>
                            </a>
                            <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 transition">
                                <span class="text-slate-700">Education</span>
                                <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded">15</span>
                            </a>
                            <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 transition">
                                <span class="text-slate-700">Events</span>
                                <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded">8</span>
                            </a>
                            <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 transition">
                                <span class="text-slate-700">Community</span>
                                <span class="bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-0.5 rounded">12</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
