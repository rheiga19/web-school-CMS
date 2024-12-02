<section class="py-20 bg-gradient-to-b from-white to-gray-100">
    <div class="container mx-auto px-4">
        <h1 class="text-5xl font-bold text-center mb-16 text-gray-800">About MyGuci</h1>

        <div class="flex flex-col lg:flex-row items-center justify-between space-y-12 lg:space-y-0 lg:space-x-12">
            <!-- Image and Quick Facts -->
            <div class="lg:w-1/2">
                <div class="relative">
                    <img src="{{ asset('asset/img/pak-Sony.jpg') }}" alt="Our Leadership" class="w-full rounded-lg shadow-2xl hover:shadow-3xl transition-shadow duration-300">
                    <div class="absolute -bottom-6 -right-6 bg-red-600 text-white p-6 rounded-lg shadow-lg transform hover:scale-105 transition-transform duration-300">
                        <p class="font-bold text-2xl">20+ Years</p>
                        <p>of Excellence</p>
                    </div>
                </div>
            </div>

            <!-- Vision, Mission, and Values -->
            <div class="lg:w-1/2 space-y-10">
                <!-- Vision -->
                <div>
                    <h2 class="text-3xl font-bold mb-4 text-red-600">Visi</h2>
                    <p class="text-gray-700 leading-relaxed">
                        Terwujudnya generasi unggul yang berintegritas, cerdas dalam ilmu pengetahuan dan teknologi, berlandaskan iman, taqwa, serta berakhlak mulia.
                    </p>
                </div>
                
                <!-- Mission -->
                <div>
                    <h2 class="text-3xl font-bold mb-4 text-red-600">Misi</h2>
                    <ul class="list-disc list-inside text-gray-700 leading-relaxed space-y-2">
                        <li>Mengembangkan pendidikan yang seimbang antara ilmu pengetahuan, teknologi, dan spiritualitas dalam membentuk generasi yang beriman dan bertaqwa.</li>
                        <li>Mendorong kesadaran akan pentingnya lingkungan hidup serta menjaga kebersihan, kesehatan, dan ketertiban untuk menciptakan lingkungan yang kondusif bagi pendidikan.</li>
                        <li>Meningkatkan kualitas pembelajaran dan bimbingan yang kreatif dan inovatif guna mencapai keunggulan akademik dan spiritual siswa.</li>
                        <li>Membangun budaya disiplin dan tanggung jawab dalam setiap aktivitas sekolah untuk membentuk karakter unggul siswa.</li>
                        <li>Menyiapkan lulusan yang kompeten, baik yang melanjutkan pendidikan ke jenjang lebih tinggi maupun yang siap terjun ke dunia kerja, sesuai dengan kebutuhan masyarakat, dunia usaha, dan industri.</li>
                    </ul>
                </div>
                <a href="{{route('about')}}" class="inline-block px-8 py-4 bg-gradient-to-r from-red-500 to-red-700 text-white font-bold rounded-full hover:from-red-600 hover:to-red-800 transition-colors duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    Learn More About Us
                </a>
            </div>
        </div>
    </div>
</section>
