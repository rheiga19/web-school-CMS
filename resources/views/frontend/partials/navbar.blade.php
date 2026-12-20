<nav class="bg-red-950/95 backdrop-blur-xl sticky top-0 z-50 border-b border-white/10">
    <div class="max-w-screen-xl flex items-center justify-between mx-auto h-[72px] px-4 sm:px-6">
        <!-- Logo Section -->
        <a href="/" class="flex items-center gap-3 shrink-0">
            <img src="{{asset('asset/img/logo.png')}}" class="h-11 w-auto drop-shadow" alt="Guna Cipta Logo" />
            <div class="text-white">
                <span class="block text-lg sm:text-xl font-bold leading-tight whitespace-nowrap">Guna Cipta</span>
                <p class="hidden sm:block text-[11px] text-red-100/80 leading-tight">Yayasan Lembaga Pendidikan</p>
            </div>
        </a>

        <!-- Mobile Menu Button -->
        <button id="menuButton" type="button" 
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-xl md:hidden hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-white/30">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Navigation Menu -->
        <div id="mainMenu" class="hidden absolute left-0 top-[72px] w-full px-4 pb-4 md:static md:block md:w-auto md:p-0">
            <ul class="flex flex-col md:flex-row md:items-center md:gap-1 p-3 md:p-0 font-medium bg-red-950 md:bg-transparent rounded-2xl md:rounded-none shadow-2xl md:shadow-none border border-white/10 md:border-0">
                <!-- Regular Menu Items -->
                <li><a href="{{route('home')}}" class="block rounded-xl px-4 py-3 md:px-3 md:py-2 {{ request()->routeIs('home') ? 'bg-white/10 text-white' : 'text-red-100' }} hover:bg-white/10 hover:text-white transition-colors">Beranda</a></li>
                <li><a href="{{route('about')}}" class="block rounded-xl px-4 py-3 md:px-3 md:py-2 {{ request()->routeIs('about') ? 'bg-white/10 text-white' : 'text-red-100' }} hover:bg-white/10 hover:text-white transition-colors">Tentang</a></li>
                <li><a href="{{route('blog')}}" class="block rounded-xl px-4 py-3 md:px-3 md:py-2 {{ request()->routeIs('blog*') ? 'bg-white/10 text-white' : 'text-red-100' }} hover:bg-white/10 hover:text-white transition-colors">Blog</a></li>
                <li><a href="{{route('event')}}" class="block rounded-xl px-4 py-3 md:px-3 md:py-2 {{ request()->routeIs('event*') ? 'bg-white/10 text-white' : 'text-red-100' }} hover:bg-white/10 hover:text-white transition-colors">Event</a></li>

                <!-- Informasi Dropdown -->
                <li class="relative">
                    <button onclick="toggleDropdown('infoMenu')" class="flex items-center w-full rounded-xl px-4 py-3 md:px-3 md:py-2 text-red-100 hover:bg-white/10 hover:text-white transition-colors">
                        Informasi
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="infoMenu" class="hidden md:absolute left-0 mt-2 w-52 rounded-xl shadow-xl bg-white p-1.5 border border-slate-100">
                        <a href="{{ route('galleryfoto')}}" class="block rounded-lg px-4 py-2.5 text-gray-700 hover:bg-red-50 hover:text-red-700">Galeri Foto</a>
                        <a href="{{ route('videogallery')}}" class="block rounded-lg px-4 py-2.5 text-gray-700 hover:bg-red-50 hover:text-red-700">Galeri Video</a>
                        <a href="{{ route('sosmed')}}" class="block rounded-lg px-4 py-2.5 text-gray-700 hover:bg-red-50 hover:text-red-700">Sosial Media</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu toggle
    const menuButton = document.getElementById('menuButton');
    const mainMenu = document.getElementById('mainMenu');
    
    menuButton.addEventListener('click', () => {
        mainMenu.classList.toggle('hidden');
    });

    // Dropdown handling
    function toggleDropdown(menuId) {
        const menu = document.getElementById(menuId);
        const allDropdowns = document.querySelectorAll('[id$="Menu"]');
        
        // Close other dropdowns
        allDropdowns.forEach(dropdown => {
            if (dropdown.id !== menuId && dropdown.id !== 'mainMenu') {
                dropdown.classList.add('hidden');
            }
        });

        // Toggle current dropdown
        menu.classList.toggle('hidden');
    }

    // Close dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.relative')) {
            document.querySelectorAll('[id$="Menu"]').forEach(dropdown => {
                if (dropdown.id !== 'mainMenu') {
                    dropdown.classList.add('hidden');
                }
            });
        }
    });

    // Make function available globally
    window.toggleDropdown = toggleDropdown;
});
</script>
