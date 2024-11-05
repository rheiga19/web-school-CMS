<nav class="bg-red-900 border-red-900 sticky top-0 z-50">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-4">
        <!-- Logo Section -->
        <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="{{asset('asset/img/logo.png')}}" class="h-12 w-auto" alt="Guna Cipta Logo" />
            <div class="text-white">
                <span class="self-center text-2xl font-bold whitespace-nowrap">Guna Cipta</span>
                <p class="text-xs text-gray-300">Yayasan Lembaga Pendidikan</p>
            </div>
        </a>

        <!-- Mobile Menu Button -->
        <button data-collapse-toggle="navbar-dropdown" type="button" 
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-white rounded-lg md:hidden hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-300" 
            aria-controls="navbar-dropdown" aria-expanded="false">
            <span class="sr-only">Open main menu</span>
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15"/>
            </svg>
        </button>

        <!-- Navigation Menu -->
        <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
            <ul class="flex flex-col md:flex-row md:items-center md:space-x-8 p-4 md:p-0 mt-4 md:mt-0 font-medium">
                <li>
                    <a href="{{route('home')}}" class="block py-2 px-3 text-white hover:text-red-200 rounded md:p-0 transition duration-200" aria-current="page">Beranda</a>
                </li>
                <li>
                    <a href="{{route('about')}}" class="block py-2 px-3 text-white hover:text-red-200 rounded md:p-0 transition duration-200">About</a>
                </li>
                <li>
                    <a href="{{route('blog')}}" class="block py-2 px-3 text-white hover:text-red-200 rounded md:p-0 transition duration-200">Blog</a>
                </li>
                <li>
                    <a href="{{route('event')}}" class="block py-2 px-3 text-white hover:text-red-200 rounded md:p-0 transition duration-200">Event</a>
                </li>

                <!-- PPDB Dropdown -->
                <li class="relative group">
                    <button class="flex items-center py-2 px-3 text-white hover:text-red-200 rounded md:p-0 transition duration-200">
                        <span>PPDB</span>
                        <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div class="absolute left-0 mt-2 w-48 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200">
                        <div class="py-1">
                            <a href="https://ppdbsmp.gunacipta.sch.id/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50">SMP GUNA CIPTA</a>
                            <a href="https://ppdbsma.gunacipta.sch.id/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50">SMA GUNA CIPTA</a>
                            <a href="https://ppdbsmk.gunacipta.sch.id/" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50">SMK GUNA CIPTA</a>
                        </div>
                    </div>
                </li>

                <!-- Informasi Dropdown -->
                <li class="relative group">
                    <button class="flex items-center py-2 px-3 text-white hover:text-red-200 rounded md:p-0 transition duration-200">
                        <span>Informasi</span>
                        <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 4 4 4-4"/>
                        </svg>
                    </button>
                    <div class="absolute left-0 mt-2 w-48 rounded-lg shadow-lg bg-white ring-1 ring-black ring-opacity-5 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition duration-200">
                        <div class="py-1">
                            <a href="{{ route('galleryfoto')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50">Gallery Foto</a>
                            <a href="{{ route('videogallery')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50">Video Gallery</a>
                            <a href="{{ route('sosmed')}}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-red-50">Sosial Media</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
