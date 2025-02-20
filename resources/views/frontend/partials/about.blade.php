<section class="bg-gradient-to-b from-white to-gray-50 py-10">
    <div class="container mx-auto px-4">
        <!-- Centered Title -->
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">About MyGuci</h1>
            <div class="h-1 w-20 bg-red-600 rounded-full mx-auto"></div>
        </div>

        <div class="flex flex-col lg:flex-row items-center gap-12">
            <!-- Image Section with Full Display -->
            <div class="w-full lg:w-1/2">
                <div class="relative">
                    <div class="absolute inset-0 bg-red-600/5 rounded-2xl transform rotate-3"></div>
                    <div class="relative max-w-[450px] mx-auto">
                        <img src="{{ asset('asset/img/pak-Sony.jpg') }}" alt="Our Leadership" 
                             class="w-full h-auto object-contain rounded-xl shadow-xl">
                        <!-- Floating Stats Card -->
                        <div class="absolute -bottom-6 -right-6 bg-gradient-to-r from-red-600 to-red-700 text-white p-4 rounded-xl shadow-xl">
                            <p class="font-bold text-xl">20+ Years</p>
                            <p class="text-sm font-medium">of Excellence</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="w-full lg:w-1/2 space-y-8">
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-red-600 mb-3">Visi</h2>
                    <p class="text-gray-700">
                        Terwujudnya generasi unggul yang berintegritas, cerdas dalam ilmu pengetahuan dan teknologi, berlandaskan iman, taqwa, serta berakhlak mulia.
                    </p>
                </div>
                
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h2 class="text-xl font-bold text-red-600 mb-3">Misi</h2>
                    <ul class="space-y-3 text-gray-700">
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-1.5 h-1.5 mt-2 rounded-full bg-red-600"></span>
                            <span>Mengembangkan pendidikan yang seimbang antara ilmu pengetahuan, teknologi, dan spiritualitas.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-1.5 h-1.5 mt-2 rounded-full bg-red-600"></span>
                            <span>Mendorong kesadaran akan pentingnya lingkungan hidup serta menjaga kebersihan.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-1.5 h-1.5 mt-2 rounded-full bg-red-600"></span>
                            <span>Meningkatkan kualitas pembelajaran dan bimbingan yang kreatif dan inovatif.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-1.5 h-1.5 mt-2 rounded-full bg-red-600"></span>
                            <span>Membangun budaya disiplin dan tanggung jawab dalam setiap aktivitas.</span>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex-shrink-0 w-1.5 h-1.5 mt-2 rounded-full bg-red-600"></span>
                            <span>Menyiapkan lulusan yang kompeten sesuai kebutuhan masyarakat dan industri.</span>
                        </li>
                    </ul>
                </div>

                <a href="{{route('about')}}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-medium rounded-xl hover:from-red-700 hover:to-red-800 transition-all transform hover:-translate-y-0.5">
                    Learn More About Us
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
