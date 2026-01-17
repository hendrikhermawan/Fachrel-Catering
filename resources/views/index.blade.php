<x-layout :title="$title" :activePage="$activePage">
    @section('page')

        {{-- Start Main --}}
        <main class="h-screen bg-catering font-poppins flex items-center relative">
            <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-black/70 z-0"></div>

            <div class="relative z-10 flex flex-col items-start pl-6 md:pl-20 space-y-3 text-slate-100">
                <h2 class="text-lg md:text-3xl tracking-wide opacity-90">
                    Selamat Datang Di
                </h2>

                <h1 class="text-4xl md:text-6xl font-semibold text-yellow-400 drop-shadow-lg">
                    Fachrel Catering
                </h1>

                <p class="text-sm md:text-lg max-w-md leading-relaxed text-slate-200">
                    Menyediakan kebutuhan catering sejak 2010 dengan cita rasa terbaik dan pelayanan profesional
                </p>
            </div>
        </main>
        {{-- End Main --}}

        {{-- Start Section I --}}
        <section class="bg-slate-100 font-poppins">
            <div class="px-10 py-12 text-center space-y-3 lg:pt-20">
                <p class="text-xl font-semibold uppercase tracking-wide text-gray-700">
                    "kualitas menu terbaik <br> dengan harga yang terjangkau."
                </p>
                <h2 class="text-sm text-yellow-500 font-semibold uppercase tracking-widest">
                    - Owner Kami Fachrel Kurniawan -
                </h2>
                <h1 class="text-4xl font-euphoria text-gray-900">
                    Fachrel Kurniawan
                </h1>
            </div>

            <div class="px-6 grid grid-cols-1 gap-y-6 pb-12 md:grid-cols-3 md:gap-x-6 lg:px-40 lg:pb-24">
                <div class="flex overflow-hidden rounded-xl shadow-md">
                    <img src="images/cateringbackground.jpg"
                        class="object-cover w-full h-full transition-transform duration-500 hover:scale-110"
                        alt="Gambar Catering">
                </div>

                <div class="flex overflow-hidden rounded-xl shadow-md">
                    <img src="images/cateringbackground.jpg"
                        class="object-cover w-full h-full transition-transform duration-500 hover:scale-110"
                        alt="Gambar Catering">
                </div>

                <div
                    class="p-10 bg-white border border-gray-200 rounded-xl shadow-lg flex flex-col justify-center">
                    <div class="text-center space-y-4 px-4">
                        <h5 class="-mb-4 text-3xl font-euphoria tracking-tight text-gray-900 lg:text-4xl">
                            Mengenal
                        </h5>
                        <h1 class="text-3xl font-bold uppercase text-gray-700">
                            kisah kami
                        </h1>

                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="h-7 mx-auto text-yellow-500">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21" />
                        </svg>

                        <p class="text-lg text-gray-600 leading-relaxed">
                            Kami berkomitmen untuk menyajikan hidangan lezat, sehat, dan berkualitas tinggi
                            dengan layanan profesional untuk setiap kebutuhan Anda.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        {{-- End Section I --}}

        {{-- Start Section II --}}
        <section class="bg-slate-100 font-poppins">
            <div class="relative bg-catering2">
                <div class="absolute inset-0 bg-black/60 z-0"></div>
                <div class="relative py-24 text-slate-100 text-center z-10 space-y-2">
                    <h1 class="font-euphoria text-5xl drop-shadow">
                        Berbagai
                    </h1>
                    <h1 class="text-4xl font-semibold tracking-wide">
                        Menu Favorit
                    </h1>
                </div>
            </div>

            <div
                class="grid grid-cols-1 py-10 px-6 gap-y-10 md:grid-cols-4 md:gap-x-6 md:px-14 lg:px-32">
                @foreach ([
                    ['ayambakarthumbnail.jpg','Ayam Bakar','Ayam / Madu / Kecap'],
                    ['cateringayamgulai.jpg','Ayam Gulai','Ayam / Santan / Rempah'],
                    ['ayamgorengthumbnail.jpg','Ayam Goreng','Ayam / Minyak / Rempah'],
                    ['ayamrendang.jpg','Ayam Rendang','Ayam / Santan / Rempah']
                ] as $menu)
                    <div>
                        <div class="overflow-hidden rounded-xl shadow-md">
                            <img src="images/{{ $menu[0] }}"
                                class="w-full h-[11em] object-cover transition-transform duration-500 hover:scale-110"
                                alt="Catering Photo">
                        </div>
                        <h1 class="text-xl font-semibold pt-3 text-gray-800">
                            {{ $menu[1] }}
                        </h1>
                        <p class="text-sm text-gray-600">
                            {{ $menu[2] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </section>
        {{-- End Section II --}}

        {{-- Start Section III --}}
        <section class="bg-slate-100 font-poppins">
            <div class="relative bg-catering3">
                <div class="absolute inset-0 bg-black/60 z-0"></div>
                <div class="relative py-24 text-slate-100 text-center z-10 space-y-2">
                    <h1 class="font-euphoria text-5xl">
                        Berbagai
                    </h1>
                    <h1 class="text-4xl font-semibold">
                        Pengalaman Terbaik
                    </h1>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-y-16 py-20">
                <div class="grid grid-cols-1 px-6 gap-y-8 md:grid-cols-2 md:gap-x-8 lg:px-32">
                    <div class="grid grid-cols-2 gap-4">
                        <img class="rounded-xl object-cover" src="images/cateringphoto2.jpg">
                        <img class="rounded-xl object-cover" src="images/cateringphoto2.jpg">
                        <img class="rounded-xl object-cover" src="images/cateringphoto2.jpg">
                        <img class="rounded-xl object-cover" src="images/cateringphoto2.jpg">
                    </div>

                    <div
                        class="p-10 bg-white border border-gray-200 rounded-xl shadow-lg shadow-yellow-400/30 flex flex-col justify-center">
                        <div class="text-center space-y-4 px-4">
                            <h5 class="text-3xl font-euphoria text-gray-900">
                                Berbagai
                            </h5>
                            <h1 class="text-3xl font-bold uppercase text-gray-700">
                                menu kami
                            </h1>

                            <p class="text-lg text-gray-600 leading-relaxed">
                                Kami berkomitmen untuk menyajikan hidangan lezat, sehat, dan berkualitas tinggi
                                dengan layanan profesional.
                            </p>

                            <a href="/pemesanan"
                                class="inline-block text-yellow-500 font-semibold underline hover:text-yellow-600 transition">
                                Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        {{-- End Section III --}}

    @endsection
</x-layout>
