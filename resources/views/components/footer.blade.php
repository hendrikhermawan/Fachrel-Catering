<footer class="bg-zinc-950 border-t border-yellow-500/10">
    <div class="mx-auto max-w-screen-xl space-y-10 px-4 pt-20 pb-10 sm:px-6 lg:space-y-20 lg:px-8">

        <div class="grid grid-cols-1 gap-12 lg:grid-cols-4">
            <!-- BRAND -->
            <div>
                <div class="flex items-center gap-x-4 text-yellow-400 font-poppins">
                    <img src="{{ asset('images/' . 'alanxcode.png') }}" alt="" class="h-20 w-20 rounded-full ring-2 ring-yellow-400/40 object-cover" />
                    <h1 class="font-semibold text-3xl tracking-wide">
                        Fachrel Catering
                    </h1>
                </div>

                <p class="mt-5 max-w-xs text-slate-300 leading-relaxed">
                    Hidangan berkualitas tinggi dengan pelayanan profesional,
                    terpercaya untuk acara Anda.
                </p>

                <ul class="mt-8 flex gap-5">
                    <li>
                        <a href="https://facebook.com/alanzagirekber" target="_blank" class="text-yellow-400 hover:text-yellow-300 transition">
                            <span class="sr-only">Facebook</span>
                            <svg class="size-6" fill="currentColor" viewBox="0 0 24 24"></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://instagram.com/alanzagi" target="_blank" class="text-yellow-400 hover:text-yellow-300 transition">
                            <span class="sr-only">Instagram</span>
                            <svg class="size-6" fill="currentColor" viewBox="0 0 24 24"></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://x.com/" target="_blank" class="text-yellow-400 hover:text-yellow-300 transition">
                            <span class="sr-only">Twitter</span>
                            <svg class="size-6" fill="currentColor" viewBox="0 0 24 24"></svg>
                        </a>
                    </li>

                    <li>
                        <a href="https://github.com/alanzagi" target="_blank" class="text-yellow-400 hover:text-yellow-300 transition">
                            <span class="sr-only">GitHub</span>
                            <svg class="size-6" fill="currentColor" viewBox="0 0 24 24"></svg>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- LINK + KONTAK + SUBSCRIBE -->
            <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:col-span-3 lg:grid-cols-4">

                <!-- HALAMAN -->
                <div>
                    <p class="font-playfair text-2xl text-slate-100 mb-4">
                        Halaman
                    </p>

                    <ul class="space-y-2 font-poppins">
                        <li>
                            <a href="{{ route('beranda') }}" class="inline-block transition hover:text-yellow-400 {{ $activePage === 'beranda' ? 'text-yellow-400' : 'text-slate-300' }}">
                                Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('layanan') }}" class="inline-block transition hover:text-yellow-400 {{ $activePage === 'layanan' ? 'text-yellow-400' : 'text-slate-300' }}">
                                Layanan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('pemesanan') }}" class="inline-block transition hover:text-yellow-400 {{ $activePage === 'pemesanan' ? 'text-yellow-400' : 'text-slate-300' }}">
                                Pemesanan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('kontak') }}" class="inline-block transition hover:text-yellow-400 {{ $activePage === 'kontak' ? 'text-yellow-400' : 'text-slate-300' }}">
                                Kontak
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- KONTAK -->
                <div>
                    <p class="font-playfair text-2xl text-slate-100 mb-6">
                        Kontak
                    </p>
                    <ul class="-ml-8 space-y-5 font-poppins text-slate-300">
                        <li class="flex items-start gap-x-4">
                            <svg class="h-5 w-5 mt-1 text-yellow-400 flex-shrink-0"></svg>
                            <span class="leading-relaxed">
                                Jl. Pyrus Biru Kota Baru Driyorejo
                            </span>
                        </li>

                        <li class="flex items-center gap-x-4">
                            <svg class="h-5 w-5 text-yellow-400 flex-shrink-0"></svg>
                            <a href="https://wa.me/087887300377" class="leading-relaxed hover:text-yellow-400 transition-colors duration-300">
                                <!-- 0815-2155-0913 -->
                                0878-8730-0377
                            </a>
                        </li>
                    </ul>


                </div>

                <!-- SUBSCRIBE -->
                <div class="bg-slate-100 rounded-xl p-6 shadow-lg md:col-span-2">
                    <h2 class="text-2xl font-playfair text-gray-900">
                        Dapatkan Informasi Terbaru!
                    </h2>

                    <p class="mt-3 text-gray-600 font-poppins leading-relaxed">
                        Masukkan nomor WhatsApp untuk mendapatkan promo dan informasi terbaru dari Fachrel Catering.
                    </p>

                    <form class="mt-6 space-y-4" name="submit-to-google-sheet">
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input type="tel" name="number" placeholder="08xx xxxx xxxx" class="flex-1 rounded-md border border-gray-300 px-4 py-3 focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>

                            <button type="submit" id="submit" class="rounded-md bg-yellow-500 px-6 py-3 font-bold text-white uppercase tracking-wide hover:bg-yellow-600 transition">
                                Kirim
                            </button>
                        </div>

                        <div id="success-message" class="hidden items-center gap-2 rounded-lg bg-green-50 p-4 text-sm text-green-800">
                            <svg class="h-4 w-4"></svg>
                            <span>
                                <strong>Berhasil!</strong> Nomor Anda telah terdaftar.
                            </span>
                        </div>
                    </form>
                </div>

            </div>
        </div>

        <!-- COPYRIGHT -->
        <div class="border-t border-yellow-500/10 pt-6">
            <p class="text-center text-sm text-slate-400 font-poppins">
                &copy; 2024 Fachrel Catering. All rights reserved.
            </p>
        </div>

    </div>
</footer>