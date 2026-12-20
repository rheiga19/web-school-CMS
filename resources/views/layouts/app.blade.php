<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#991b1b">
    <meta name="description" content="Yayasan Lembaga Pendidikan Guna Cipta">
    <title>@yield('title', 'Yayasan Lembaga Guna Cipta')</title>
    <link rel="icon" href="{{ asset('asset/img/logo.png') }}" type="image/x-icon">
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans bg-white text-slate-800">
    @include('frontend.partials.navbar')
    <main>
        @yield('content')
        <div class="fixed right-6 bottom-6 z-50">
                <!-- Toggle Button -->
                <button id="socialToggle" 
                        class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white transform hover:scale-110 transition-all duration-300 shadow-lg mb-4">
                    <i class="fas fa-share-alt text-xl"></i>
                </button>

                <!-- Social Media Group -->
                <div id="socialGroup" class="flex flex-col-reverse gap-4 transition-all duration-300 scale-0 origin-bottom-right absolute bottom-full right-0 mb-4">
                    <!-- Instagram -->
                    <a href="https://www.instagram.com/ylpgunacipta/" 
                    target="_blank"
                    class="w-12 h-12 bg-gradient-to-br from-pink-500 via-red-500 to-yellow-500 rounded-full flex items-center justify-center text-white transform hover:scale-110 hover:-translate-x-2 transition-all duration-300 shadow-lg">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>

                    <!-- Facebook -->
                    <a href="https://facebook.com/gunacipta"
                    target="_blank" 
                    class="w-12 h-12 bg-blue-600 rounded-full flex items-center justify-center text-white transform hover:scale-110 hover:-translate-x-2 transition-all duration-300 shadow-lg">
                        <i class="fab fa-facebook-f text-xl"></i>
                    </a>

                    <!-- YouTube -->
                    <a href="https://www.youtube.com/@officialgunacipta"
                    target="_blank"
                    class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center text-white transform hover:scale-110 hover:-translate-x-2 transition-all duration-300 shadow-lg">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>

                    <!-- TikTok -->
                    <a href="#"
                    target="_blank"
                    class="w-12 h-12 bg-black rounded-full flex items-center justify-center text-white transform hover:scale-110 hover:-translate-x-2 transition-all duration-300 shadow-lg">
                        <i class="fab fa-tiktok text-xl"></i>
                    </a>
                </div>
            </div>
    </main>

    @include('frontend.partials.footer')
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/1.6.5/flowbite.min.js"></script>
    @stack('scripts')
</body>
<script>
document.getElementById('socialToggle').addEventListener('click', function() {
    const socialGroup = document.getElementById('socialGroup');
    socialGroup.classList.toggle('scale-0');
});
</script>
</html>
