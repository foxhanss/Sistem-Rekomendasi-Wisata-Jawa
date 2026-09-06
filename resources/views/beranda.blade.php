<!DOCTYPE html>
<html lang="id">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TemanTrip - Sistem Rekomendasi Wisata Jawa</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <style>
        .card-hover {
            transition: all 0.3s ease;
        }


        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }


        .pattern-bg {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }


        /* 3D Flip Effect on Click */
        .destination-card {
            perspective: 1000px;
        }


        .destination-card.clicked .bg-slate-800 {
            animation: flip 0.6s ease-in-out;
        }


        @keyframes flip {
            0% {
                transform: rotateY(0deg);
            }


            50% {
                transform: rotateY(180deg);
            }


            100% {
                transform: rotateY(360deg);
            }
        }


        /* Shake effect */
        .destination-card:active {
            animation: shake 0.3s ease-in-out;
        }


        @keyframes shake {


            0%,
            100% {
                transform: translateX(0);
            }


            25% {
                transform: translateX(-5px);
            }


            75% {
                transform: translateX(5px);
            }
        }


        /* Glow effect on hover */
        .destination-card:hover .bg-slate-800 {
            box-shadow: 0 0 30px rgba(59, 130, 246, 0.6),
                0 0 60px rgba(59, 130, 246, 0.4);
        }


        /* Scroll To Top Button (progress) */
        #scrollTopBtn {
            position: fixed;
            right: 20px;
            bottom: 22px;
            width: 56px;
            height: 56px;
            border-radius: 9999px;
            display: grid;
            place-items: center;
            z-index: 9999;
            cursor: pointer;


            /* hidden default */
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: opacity .2s ease, transform .2s ease, visibility .2s ease;
        }


        #scrollTopBtn.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }


        #scrollTopBtn .btn-core {
            width: 44px;
            height: 44px;
            border-radius: 9999px;
            display: grid;
            place-items: center;
            background: rgba(255, 255, 255, .92);
            box-shadow: 0 12px 28px rgba(0, 0, 0, .18);
            transition: transform .2s ease;
        }


        #scrollTopBtn:hover .btn-core {
            transform: scale(1.05);
        }


        /* Smooth scroll overall */
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>


<body class="font-sans antialiased bg-gray-50">


    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">
                        TemanTrip
                    </h1>
                </div>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('beranda') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Beranda</a>
                    <a href="{{ route('destinasi.index') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Destinasi</a>

                    @auth
                    @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">
                        Dashboard Admin
                    </a>
                    @endif

                    <!-- Profile Dropdown -->
                    <div class="relative" id="profileDropdownWrapper">
                        <button
                            type="button"
                            id="profileDropdownBtn"
                            class="flex items-center gap-2 text-gray-700 hover:text-blue-600 font-medium transition select-none">
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-full bg-blue-600 text-white text-sm font-bold">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>

                        <div
                            id="profileDropdownMenu"
                            class="hidden absolute right-0 mt-3 w-56 bg-white rounded-xl shadow-xl border border-gray-100 overflow-hidden z-50">
                            <div class="px-4 py-3 bg-gray-50">
                                <p class="text-sm font-semibold text-gray-800 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                            </div>

                            <div class="border-t border-gray-100"></div>

                            <div class="py-2">
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600 font-medium transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700 transition shadow-md">
                        Daftar
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>


    <!-- Hero Section -->
    <section class="relative py-20 overflow-hidden" style="min-height: 600px;">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero-jawa.png') }}" alt="Wisata Jawa" class="w-full h-full object-cover">
        </div>


        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-6 leading-tight">PULAU JAWA</h1>
                <p class="text-xl md:text-2xl text-white mb-8 max-w-3xl mx-auto leading-relaxed">
                    Selamat Datang Di Sistem Rekomendasi Destinasi Wisata Di Pulau Jawa.
                    Temukan Wisata Indah Dan Menakjubkan Yang Anda Inginkan Dan Butuhkan Hanya Dengan
                    Menjawab Beberapa Pertanyaan Dari Kami Dan Temukan Pengalaman Baru Di Tanah Jawa
                    Ini!
                </p>
                <a href="{{ route('forward.start') }}"
                    class="inline-block bg-white text-blue-600 px-10 py-4 rounded-full text-lg font-bold hover:bg-gray-100 transition shadow-xl transform hover:scale-105">
                    Temukan Sekarang
                </a>
            </div>
        </div>
    </section>


    <!-- Main Features Section -->
    <section class="py-16 bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold text-center text-white mb-12">
                Temukan Jenis Wisata Favoritmu di Pulau Jawa
            </h2>


            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 items-stretch">
                <!-- Wisata Alam -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-xl transform transition duration-300 hover:scale-105 flex flex-col h-full">
                    <div class="h-48 relative overflow-hidden">
                        <img src="{{ asset('images/Wisata-Alam.png') }}" alt="Wisata Alam" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">
                            Wisata Alam
                        </h3>

                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Nikmati Pesona Alam Pulau Jawa, Mulai Dari Pegunungan Yang Hijau Dan Menyejukkan,
                            Pantai-Pantai Dengan Pasir Yang Halus Dan Ombak Indah, Hingga Air Terjun Yang
                            Menakjubkan.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('destinasi.index') }}"
                                class="inline-block bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 transition font-semibold">
                                Learn More →
                            </a>
                        </div>
                    </div>
                </div>


                <!-- Wisata Kuliner -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-xl transform transition duration-300 hover:scale-105 flex flex-col h-full">
                    <div class="h-48 relative overflow-hidden">
                        <img src="{{ asset('images/Kuliner.png') }}" alt="Kuliner" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">
                            Kuliner
                        </h3>

                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Jelajahi Kota Jawa Dengan Keliling Untuk Mencoba Berbagai Macam Kuliner Yang Unik
                            Dan Beragam, Dari Jenis Makanan Tradisional Hingga Fusion Modern Yang Wajib Dicoba.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('destinasi.index') }}"
                                class="inline-block bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 transition font-semibold">
                                Learn More →
                            </a>
                        </div>
                    </div>
                </div>


                <!-- Wisata Modern -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-xl transform transition duration-300 hover:scale-105 flex flex-col h-full">
                    <div class="h-48 relative overflow-hidden">
                        <img src="{{ asset('images/Wisata-Modern.png') }}" alt="Wisata Modern" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">
                            Wisata Modern
                        </h3>

                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Rasakan Sensasi Berwisata Di Tempat-Tempat Modern Seperti Taman Hiburan,
                            Wahana Permainan Yang Seru, Hingga Gedung Dengan Infrastruktur Yang Canggih
                            Dan Indah.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('destinasi.index') }}"
                                class="inline-block bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 transition font-semibold">
                                Learn More →
                            </a>
                        </div>
                    </div>
                </div>


                <!-- Sejarah/Budaya -->
                <div class="card-hover bg-white rounded-2xl overflow-hidden shadow-xl transform transition duration-300 hover:scale-105 flex flex-col h-full">
                    <div class="h-48 relative overflow-hidden">
                        <img src="{{ asset('images/Sejarah-Budaya.png') }}" alt="Sejarah Budaya" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                    </div>
                    <div class="p-6 flex flex-col flex-1">
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">
                            Sejarah/Budaya
                        </h3>

                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Jelajahi Sejarah Tanah Jawa Dengan Mengunjungi Berbagai Situs Bersejarah
                            Seperti Candi-Candi Kuno, Museum Bersejarah, Dan Tempat Yang Sarat Dengan
                            Kebudayaan Dan Tradisi Jawa.
                        </p>

                        <div class="mt-auto">
                            <a href="{{ route('destinasi.index') }}"
                                class="inline-block bg-blue-500 text-white px-6 py-2 rounded-full hover:bg-blue-600 transition font-semibold">
                                Learn More →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- CTA Section -->
    <section class="py-16 bg-blue-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <h2 class="text-4xl font-bold text-gray-800 mb-6">
                Siap Menemukan Destinasi Wisata Impianmu?
            </h2>

            <p class="text-xl text-gray-700 mb-8">
                Mulai konsultasi sekarang dan dapatkan rekomendasi destinasi wisata terbaik di Pulau Jawa
                yang sesuai dengan preferensi dan budget kamu!
            </p>

            <div class="flex justify-center">
                <a href="{{ route('forward.start') }}"
                    class="inline-block bg-blue-600 text-white px-12 py-4 rounded-full text-lg font-bold hover:bg-blue-700 transition shadow-md">
                    Coba Sekarang
                </a>
            </div>

        </div>
    </section>


    <!-- Features Highlight -->
    <section class="py-16 bg-slate-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-white mb-4">3 Keajaiban Indonesia yang Diakui Dunia</h2>
            </div>


            <div class="grid md:grid-cols-3 gap-8">
                <!-- Card 1 -->
                <div class="destination-card group cursor-pointer h-full">
                    <div class="bg-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col h-full transform transition-all duration-500 hover:scale-105 hover:shadow-blue-500/50">
                        <div class="h-64 relative overflow-hidden">
                            <img src="{{ asset('images/kawah-ijen.png') }}" alt="Kawah Ijen Banyuwangi"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 group-hover:rotate-2">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-transparent opacity-80 group-hover:opacity-60 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-blue-500/90 backdrop-blur-sm text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">
                                Jawa Timur
                            </div>
                        </div>
                        <div class="p-6 text-center bg-slate-800 group-hover:bg-slate-700 transition-colors duration-300 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-blue-400 transition-colors duration-300">
                                    Kawah Ijen - Banyuwangi
                                </h3>
                                <p class="text-gray-300 text-sm mb-4">
                                    Blue Fire Phenomenon - UNESCO Global Geopark
                                </p>
                            </div>
                            <div class="flex justify-center gap-2 mt-2">
                                <div class="w-8 h-1 bg-red-500 rounded-full"></div>
                                <div class="w-1 h-1 bg-white/50 rounded-full"></div>
                                <div class="w-1 h-1 bg-white/50 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Card 2 -->
                <div class="destination-card group cursor-pointer h-full">
                    <div class="bg-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col h-full transform transition-all duration-500 hover:scale-105 hover:shadow-amber-500/50">
                        <div class="h-64 relative overflow-hidden">
                            <img src="{{ asset('images/candi-borobudur.png') }}" alt="Candi Borobudur Jawa Tengah"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 group-hover:rotate-2">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-transparent opacity-80 group-hover:opacity-60 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-amber-500/90 backdrop-blur-sm text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">
                                Jawa Tengah
                            </div>
                        </div>
                        <div class="p-6 text-center bg-slate-800 group-hover:bg-slate-700 transition-colors duration-300 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-amber-400 transition-colors duration-300">
                                    Candi Borobudur - Jawa Tengah
                                </h3>
                                <p class="text-gray-300 text-sm mb-4">
                                    Candi Buddha Terbesar di Dunia - UNESCO World Heritage
                                </p>
                            </div>
                            <div class="flex justify-center gap-2 mt-2">
                                <div class="w-1 h-1 bg-white/50 rounded-full"></div>
                                <div class="w-8 h-1 bg-red-500 rounded-full"></div>
                                <div class="w-1 h-1 bg-white/50 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Card 3 -->
                <div class="destination-card group cursor-pointer h-full">
                    <div class="bg-slate-800 rounded-2xl overflow-hidden shadow-2xl flex flex-col h-full transform transition-all duration-500 hover:scale-105 hover:shadow-green-500/50">
                        <div class="h-64 relative overflow-hidden">
                            <img src="{{ asset('images/pulau-komodo.png') }}" alt="Pulau Komodo Nusa Tenggara Timur"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-125 group-hover:rotate-2">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/50 to-transparent opacity-80 group-hover:opacity-60 transition-opacity duration-500"></div>
                            <div class="absolute top-4 right-4 bg-green-500/90 backdrop-blur-sm text-white px-4 py-2 rounded-full text-xs font-bold shadow-lg">
                                NTT
                            </div>
                        </div>
                        <div class="p-6 text-center bg-slate-800 group-hover:bg-slate-700 transition-colors duration-300 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-2xl font-bold text-white mb-2 group-hover:text-green-400 transition-colors duration-300">
                                    Pulau Komodo - Nusa Tenggara Timur
                                </h3>
                                <p class="text-gray-300 text-sm mb-4">
                                    Habitat Komodo Dragon - UNESCO World Heritage
                                </p>
                            </div>
                            <div class="flex justify-center gap-2 mt-2">
                                <div class="w-1 h-1 bg-white/50 rounded-full"></div>
                                <div class="w-1 h-1 bg-white/50 rounded-full"></div>
                                <div class="w-8 h-1 bg-red-500 rounded-full"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Location Focus -->
    <section class="py-16 bg-blue-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-2xl overflow-hidden mb-8">
                <div class="grid grid-cols-1">
                    <!-- TOP: Text Content -->
                    <div class="p-8 md:p-12">
                        <span class="inline-block bg-blue-100 text-blue-600 px-4 py-2 rounded-full text-base md:text-lg font-semibold mb-4 w-fit">
                            Lokasi: Jawa Timur
                        </span>


                        <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-6">
                            Kawah Ijen menyimpan keajaiban alam yang tak dimiliki tempat lain di dunia
                        </h2>


                        <p class="text-gray-600 text-base md:text-lg mb-6 leading-relaxed">
                            Di sinilah muncul fenomena "blue fire" — sebuah pemandangan langka yang hanya dapat ditemukan di dua tempat di bumi. Selain pesona api birunya, Kawah Ijen memiliki danau asam berwarna hijau toska yang menawan, dikelilingi kawah megah berbentuk cekungan pegunungan yang memukau. Setiap hari, wisatawan mendaki dini hari untuk menyaksikan keajaiban alam yang seolah datang dari dunia lain.
                        </p>


                        <p class="text-gray-600 text-base md:text-lg mb-8 leading-relaxed">
                            Di tahun 2023, kawah ini diakui sebagai UNESCO Global Geopark, menandakan bahwa keindahan dan nilai geologinya diakui secara internasional. Kawah Ijen bukan sekadar gunung, tapi mahakarya alam Indonesia yang membakar rasa kagum siapa pun yang melihatnya.
                        </p>


                        <a href="{{ route('destinasi.index') }}"
                            class="inline-block bg-blue-600 text-white px-8 py-4 rounded-full font-bold hover:bg-blue-700 transition transform hover:scale-105 shadow-lg">
                            Lihat Destinasi Lain
                        </a>
                    </div>


                    <!-- BOTTOM: Images -->
                    <div class="p-4 pt-0 md:p-6 md:pt-0">
                        <div class="grid md:grid-cols-2 gap-4">
                            <!-- Left image (was top) -->
                            <div class="relative h-64 md:h-80 overflow-hidden rounded-3xl shadow-xl group">
                                <img src="{{ asset('images/kawah-ijen-blue-fire.png') }}"
                                    alt="Blue Fire Kawah Ijen"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 group-hover:rotate-1">
                                <div class="absolute inset-0 bg-gradient-to-t from-blue-900/40 to-transparent"></div>
                            </div>


                            <!-- Right image (was bottom) -->
                            <div class="relative h-64 md:h-80 overflow-hidden rounded-3xl shadow-xl group">
                                <img src="{{ asset('images/kawah-ijen-sunrise.png') }}"
                                    alt="Kawah Ijen Sunrise"
                                    class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 group-hover:rotate-1">
                                <div class="absolute inset-0 bg-gradient-to-t from-orange-900/40 to-transparent"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>


    <!-- Footer -->
    <footer class="bg-slate-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 text-blue-400">
                        TemanTrip
                    </h3>
                    <p class="text-gray-400">
                        Sistem Rekomendasi Destinasi Wisata Terbaik di Pulau Jawa menggunakan metode Forward Chaining.
                    </p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Layanan</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="{{ route('forward.start') }}" class="hover:text-white transition">Forward Chaining</a></li>
                        <li><a href="{{ route('destinasi.index') }}" class="hover:text-white transition">Daftar Destinasi</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Kontak</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li>sekarn156@gmail.com</li>
                        <li>+62 89528093193</li>
                        <li>Jawa Barat, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 TemanTrip. All rights reserved.</p>
            </div>
        </div>
    </footer>


    <!-- Scroll To Top Button (progress ring) -->
    <button id="scrollTopBtn" aria-label="Kembali ke atas" title="Kembali ke atas">
        <!-- ring -->
        <svg width="56" height="56" viewBox="0 0 56 56" class="absolute">
            <circle cx="28" cy="28" r="24" stroke="rgba(255,255,255,0.25)" stroke-width="4" fill="none"></circle>
            <circle id="scrollProgressCircle"
                cx="28" cy="28" r="24"
                stroke="rgba(59,130,246,0.95)" stroke-width="4"
                stroke-linecap="round"
                fill="none"
                transform="rotate(-90 28 28)">
            </circle>
        </svg>


        <!-- core button -->
        <span class="btn-core">
            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5 15l7-7 7 7"></path>
            </svg>
        </span>
    </button>


    <!-- JavaScript -->
    <script>
        // Click effect untuk destination-card (punyamu tetap)
        document.querySelectorAll('.destination-card').forEach(card => {
            card.addEventListener('click', function() {
                this.classList.add('clicked');
                setTimeout(() => this.classList.remove('clicked'), 600);
            });
        });


        // Scroll-to-top + progress ring realtime
        const btn = document.getElementById('scrollTopBtn');
        const circle = document.getElementById('scrollProgressCircle');


        const r = 24;
        const circumference = 2 * Math.PI * r;
        circle.style.strokeDasharray = `${circumference}`;
        circle.style.strokeDashoffset = `${circumference}`;


        function updateScrollProgress() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop || 0;
            const docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
            const progress = docHeight > 0 ? (scrollTop / docHeight) : 0;


            // ring fill
            const offset = circumference - (progress * circumference);
            circle.style.strokeDashoffset = `${offset}`;


            // show/hide button
            if (scrollTop > 200) btn.classList.add('show');
            else btn.classList.remove('show');
        }


        window.addEventListener('scroll', updateScrollProgress, {
            passive: true
        });
        window.addEventListener('resize', updateScrollProgress);
        updateScrollProgress();


        btn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                left: 0,
                behavior: 'smooth'
            });
        });

        // Profile dropdown toggle (tanpa library tambahan)
        const profileBtn = document.getElementById('profileDropdownBtn');
        const profileMenu = document.getElementById('profileDropdownMenu');
        const wrapper = document.getElementById('profileDropdownWrapper');

        if (profileBtn && profileMenu && wrapper) {
            profileBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                profileMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', (e) => {
                if (!wrapper.contains(e.target)) {
                    profileMenu.classList.add('hidden');
                }
            });

            window.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    profileMenu.classList.add('hidden');
                }
            });
        }
    </script>
</body>


</html>