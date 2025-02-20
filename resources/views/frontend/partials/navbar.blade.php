<nav class="bg-gradient-to-r from-red-900 to-red-800 sticky top-0 z-50">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <!-- Logo Section -->
        <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{asset('asset/img/logo.png')}}" class="h-10 w-auto" alt="Guna Cipta Logo" />
            <div class="text-white">
                <span class="self-center text-xl font-bold whitespace-nowrap">Guna Cipta</span>
                <p class="text-xs text-gray-200">Yayasan Lembaga Pendidikan</p>
            </div>
        </a>

        <!-- Mobile Menu Button -->
        <button id="menuButton" type="button" 
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg md:hidden hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <!-- Navigation Menu -->
        <div id="mainMenu" class="hidden w-full md:block md:w-auto">
            <ul class="flex flex-col md:flex-row md:space-x-8 mt-4 md:mt-0 md:border-0 p-4 md:p-0 font-medium bg-red-900 md:bg-transparent rounded-lg">
                <!-- Regular Menu Items -->
                <li><a href="{{route('home')}}" class="block py-2 px-3 text-white rounded hover:bg-red-700 md:hover:bg-transparent md:hover:text-red-200 md:p-0 transition-colors">Beranda</a></li>
                <li><a href="{{route('about')}}" class="block py-2 px-3 text-white rounded hover:bg-red-700 md:hover:bg-transparent md:hover:text-red-200 md:p-0 transition-colors">About</a></li>
                <li><a href="{{route('blog')}}" class="block py-2 px-3 text-white rounded hover:bg-red-700 md:hover:bg-transparent md:hover:text-red-200 md:p-0 transition-colors">Blog</a></li>
                <li><a href="{{route('event')}}" class="block py-2 px-3 text-white rounded hover:bg-red-700 md:hover:bg-transparent md:hover:text-red-200 md:p-0 transition-colors">Event</a></li>

                <!-- PPDB Dropdown -->
                <li class="relative">
                    <button onclick="toggleDropdown('ppdbMenu')" class="flex items-center w-full py-2 px-3 text-white rounded hover:bg-red-700 md:hover:bg-transparent md:hover:text-red-200 md:p-0 transition-colors">
                        PPDB
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="ppdbMenu" class="hidden md:absolute left-0 mt-2 w-48 rounded-lg shadow-lg bg-white">
                        <a href="https://ppdbsmp.gunacipta.sch.id/" class="block px-4 py-2 text-gray-700 hover:bg-red-50">SMP GUNA CIPTA</a>
                        <a href="https://ppdbsma.gunacipta.sch.id/" class="block px-4 py-2 text-gray-700 hover:bg-red-50">SMA GUNA CIPTA</a>
                        <a href="https://ppdbsmk.gunacipta.sch.id/" class="block px-4 py-2 text-gray-700 hover:bg-red-50">SMK GUNA CIPTA</a>
                    </div>
                </li>

                <!-- Informasi Dropdown -->
                <li class="relative">
                    <button onclick="toggleDropdown('infoMenu')" class="flex items-center w-full py-2 px-3 text-white rounded hover:bg-red-700 md:hover:bg-transparent md:hover:text-red-200 md:p-0 transition-colors">
                        Informasi
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div id="infoMenu" class="hidden md:absolute left-0 mt-2 w-48 rounded-lg shadow-lg bg-white">
                        <a href="{{ route('galleryfoto')}}" class="block px-4 py-2 text-gray-700 hover:bg-red-50">Gallery Foto</a>
                        <a href="{{ route('videogallery')}}" class="block px-4 py-2 text-gray-700 hover:bg-red-50">Video Gallery</a>
                        <a href="{{ route('sosmed')}}" class="block px-4 py-2 text-gray-700 hover:bg-red-50">Sosial Media</a>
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
