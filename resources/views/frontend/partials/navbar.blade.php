<nav class="bg-red-900 border-red-900 sticky top-0 z-50">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <!-- Logo Section remains the same -->
        <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{asset('asset/img/logo.png')}}" class="h-8 sm:h-12 w-auto" alt="Guna Cipta Logo" />
            <div class="text-white">
                <span class="self-center text-lg sm:text-2xl font-bold whitespace-nowrap">Guna Cipta</span>
                <p class="text-[10px] sm:text-xs text-gray-300">Yayasan Lembaga Pendidikan</p>
            </div>
        </a>

        <!-- Mobile Menu Button remains the same -->
        <button data-collapse-toggle="navbar-dropdown" type="button" 
            class="inline-flex items-center p-2 w-9 h-9 justify-center text-sm text-white rounded-lg md:hidden hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-300" 
            aria-controls="navbar-dropdown" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
            </svg>
        </button>

        <!-- Navigation Menu with enhanced dropdown -->
        <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
            <ul class="flex flex-col font-medium md:flex-row bg-red-900 md:bg-transparent rounded-lg md:space-x-8 mt-4 md:mt-0 md:border-0 md:p-0 p-2">
                <!-- Regular menu items remain the same -->
                <li>
                    <a href="{{route('home')}}" class="block py-2 px-3 text-sm sm:text-base text-white rounded hover:bg-red-800 md:hover:bg-transparent md:hover:text-red-200 md:p-0">Beranda</a>
                </li>
                <li>
                    <a href="{{route('about')}}" class="block py-2 px-3 text-sm sm:text-base text-white rounded hover:bg-red-800 md:hover:bg-transparent md:hover:text-red-200 md:p-0">About</a>
                </li>
                <li>
                    <a href="{{route('blog')}}" class="block py-2 px-3 text-sm sm:text-base text-white rounded hover:bg-red-800 md:hover:bg-transparent md:hover:text-red-200 md:p-0">Blog</a>
                </li>
                <li>
                    <a href="{{route('event')}}" class="block py-2 px-3 text-sm sm:text-base text-white rounded hover:bg-red-800 md:hover:bg-transparent md:hover:text-red-200 md:p-0">Event</a>
                </li>

                <!-- Enhanced PPDB Dropdown -->
                <li class="relative group">
                    <button onclick="toggleDropdown('ppdbDropdown')" class="flex items-center justify-between w-full py-2 px-3 text-sm sm:text-base text-white rounded hover:bg-red-800 md:hover:bg-transparent md:hover:text-red-200 md:p-0 md:w-auto">
                        PPDB
                        <svg class="w-2.5 h-2.5 ms-2.5 transition-transform duration-200 group-hover:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div id="ppdbDropdown" class="hidden md:group-hover:block md:absolute left-0 z-10 md:mt-2 w-full md:w-48 transition-all duration-300 ease-in-out transform md:opacity-0 md:translate-y-2 group-hover:opacity-100 group-hover:translate-y-0">
                        <ul class="md:bg-white md:rounded-lg md:shadow-lg py-2 text-sm bg-red-800 md:bg-white rounded">
                            <li><a href="https://ppdbsmp.gunacipta.sch.id/" class="block px-4 py-2.5 text-white md:text-gray-700 hover:bg-red-700 md:hover:bg-red-50 transition-colors duration-200">SMP GUNA CIPTA</a></li>
                            <li><a href="https://ppdbsma.gunacipta.sch.id/" class="block px-4 py-2.5 text-white md:text-gray-700 hover:bg-red-700 md:hover:bg-red-50 transition-colors duration-200">SMA GUNA CIPTA</a></li>
                            <li><a href="https://ppdbsmk.gunacipta.sch.id/" class="block px-4 py-2.5 text-white md:text-gray-700 hover:bg-red-700 md:hover:bg-red-50 transition-colors duration-200">SMK GUNA CIPTA</a></li>
                        </ul>
                    </div>
                </li>

                <!-- Enhanced Informasi Dropdown -->
                <li class="relative group">
                    <button onclick="toggleDropdown('informasiDropdown')" class="flex items-center justify-between w-full py-2 px-3 text-sm sm:text-base text-white rounded hover:bg-red-800 md:hover:bg-transparent md:hover:text-red-200 md:p-0 md:w-auto">
                        Informasi
                        <svg class="w-2.5 h-2.5 ms-2.5 transition-transform duration-200 group-hover:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div id="informasiDropdown" class="hidden md:group-hover:block md:absolute left-0 z-10 md:mt-2 w-full md:w-48 transition-all duration-300 ease-in-out transform md:opacity-0 md:translate-y-2 group-hover:opacity-100 group-hover:translate-y-0">
                        <ul class="md:bg-white md:rounded-lg md:shadow-lg py-2 text-sm bg-red-800 md:bg-white rounded">
                            <li><a href="{{ route('galleryfoto')}}" class="block px-4 py-2.5 text-white md:text-gray-700 hover:bg-red-700 md:hover:bg-red-50 transition-colors duration-200">Gallery Foto</a></li>
                            <li><a href="{{ route('videogallery')}}" class="block px-4 py-2.5 text-white md:text-gray-700 hover:bg-red-700 md:hover:bg-red-50 transition-colors duration-200">Video Gallery</a></li>
                            <li><a href="{{ route('sosmed')}}" class="block px-4 py-2.5 text-white md:text-gray-700 hover:bg-red-700 md:hover:bg-red-50 transition-colors duration-200">Sosial Media</a></li>
                        </ul>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const button = document.querySelector('[data-collapse-toggle="navbar-dropdown"]');
        const menu = document.getElementById('navbar-dropdown');
        
        button.addEventListener('click', function() {
            menu.classList.toggle('hidden');
        });
    });

    function toggleDropdown(dropdownId) {
        if (window.innerWidth < 768) {
            const dropdown = document.getElementById(dropdownId);
            const allDropdowns = document.querySelectorAll('[id$="Dropdown"]');
            
            allDropdowns.forEach(el => {
                if (el.id !== dropdownId) {
                    el.classList.add('hidden');
                }
            });
            
            dropdown.classList.toggle('hidden');
        }
    }

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.group') && window.innerWidth < 768) {
            document.querySelectorAll('[id$="Dropdown"]').forEach(el => {
                el.classList.add('hidden');
            });
        }
    });
</script>
