<nav class="absolute top-0 left-0 w-full bg-black/60 backdrop-blur-md z-50 font-poppins">
    <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto px-6 py-4">
        
        <a href="https://instagram.com/alanzagi" 
           class="flex items-center space-x-3 rtl:space-x-reverse group" 
           target="_blank">
            <span
                class="self-center text-2xl font-semibold tracking-wide whitespace-nowrap text-yellow-400 group-hover:text-yellow-300 transition-colors duration-300">
                Fachrel Catering
            </span>
        </a>

        <div class="flex md:order-2">
            <button data-collapse-toggle="navbar-cta" type="button"
                class="inline-flex items-center justify-center w-10 h-10 text-yellow-400 rounded-lg md:hidden 
                       hover:bg-yellow-400/20 focus:outline-none focus:ring-2 focus:ring-yellow-400 transition"
                aria-controls="navbar-cta" aria-expanded="false">
                <span class="sr-only">Open main menu</span>
                <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 17 14">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 1h15M1 7h15M1 13h15" />
                </svg>
            </button>
        </div>

        <div class="items-center hidden w-full md:flex md:w-auto md:order-1 md:ml-auto" id="navbar-cta">
            <ul
                class="flex flex-col mt-4 rounded-xl bg-white/95 shadow-lg text-gray-900
                       md:flex-row md:space-x-6 md:mt-0 md:bg-transparent md:shadow-none md:text-slate-100">

                <li>
                    <a href="{{ route('beranda') }}"
                        class="block px-4 py-2 rounded-lg text-lg transition-all duration-300
                        {{ $activePage === 'beranda'
                            ? 'bg-yellow-400 text-white md:bg-transparent md:text-yellow-400'
                            : 'hover:bg-yellow-400 hover:text-white md:hover:bg-transparent md:hover:text-yellow-400' }}">
                        Beranda
                    </a>
                </li>

                <li>
                    <a href="{{ route('layanan') }}"
                        class="block px-4 py-2 rounded-lg text-lg transition-all duration-300
                        {{ $activePage === 'layanan'
                            ? 'bg-yellow-400 text-white md:bg-transparent md:text-yellow-400'
                            : 'hover:bg-yellow-400 hover:text-white md:hover:bg-transparent md:hover:text-yellow-400' }}">
                        Layanan
                    </a>
                </li>

                <li>
                    <a href="{{ route('pemesanan') }}"
                        class="block px-4 py-2 rounded-lg text-lg transition-all duration-300
                        {{ $activePage === 'pemesanan'
                            ? 'bg-yellow-400 text-white md:bg-transparent md:text-yellow-400'
                            : 'hover:bg-yellow-400 hover:text-white md:hover:bg-transparent md:hover:text-yellow-400' }}">
                        Pemesanan
                    </a>
                </li>

                <li>
                    <a href="{{ route('kontak') }}"
                        class="block px-4 py-2 rounded-lg text-lg transition-all duration-300
                        {{ $activePage === 'kontak'
                            ? 'bg-yellow-400 text-white md:bg-transparent md:text-yellow-400'
                            : 'hover:bg-yellow-400 hover:text-white md:hover:bg-transparent md:hover:text-yellow-400' }}">
                        Kontak
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>
