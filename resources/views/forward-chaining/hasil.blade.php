<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hasil Rekomendasi Wisata - TemanTrip</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-blue-50 text-slate-900">

    <div class="min-h-screen">

        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">


            {{-- =========================================================
                 HEADER
            ========================================================== --}}
            <div class="text-center mb-10">

                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 mb-3 tracking-tight">
                    Hasil Rekomendasi Wisata Kamu
                </h1>

                <p class="text-lg md:text-xl text-slate-600">
                    Destinasi wisata terbaik berdasarkan preferensimu
                </p>

            </div>


            {{-- =========================================================
                 DATA HASIL
            ========================================================== --}}
            @php
                $hasilList = $hasil ?? [];

                if ($hasilList instanceof \Illuminate\Support\Collection) {
                    $hasilList = $hasilList->all();
                }

                if (!is_array($hasilList)) {
                    $hasilList = [];
                }

                $top = $hasilList[0] ?? null;

                $topDest = data_get($top, 'destinasi');

                $topDestinasiId =
                    data_get($top, 'destinasi_id')
                    ?? data_get($topDest, 'id');

                $topDestinasiNama =
                    data_get($top, 'destinasi_nama')
                    ?? data_get($topDest, 'nama');

                $topLokasi =
                    data_get($topDest, 'lokasi')
                    ?? data_get($top, 'lokasi')
                    ?? '-';

                $topScoreRaw = (float) (
                    data_get($top, 'score_final')
                    ?? data_get($top, 'score')
                    ?? 0
                );

                $topPersen = (int) round($topScoreRaw * 100);

                $topDesc =
                    data_get($topDest, 'deskripsi')
                    ?? data_get($topDest, 'deskripsi_singkat');

                $topGambar =
                    data_get($topDest, 'gambar_url')
                    ?? asset('images/placeholder.jpg');
            @endphp


            @if(count($hasilList) > 0 && $topDestinasiId)


                {{-- =====================================================
                     REKOMENDASI TERBAIK
                ====================================================== --}}
                <div
                    class="bg-white
                           rounded-3xl
                           overflow-hidden
                           border border-blue-100
                           shadow-xl
                           mb-10">

                    <div class="grid md:grid-cols-5">


                        {{-- GAMBAR --}}
                        <div class="md:col-span-2 relative min-h-[300px]">

                            <img
                                src="{{ $topGambar }}"
                                alt="{{ $topDestinasiNama ?? 'Destinasi' }}"
                                class="absolute inset-0 w-full h-full object-cover"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('images/placeholder.jpg') }}';">

                            {{-- Overlay tipis --}}
                            <div class="absolute inset-0 bg-slate-900/20"></div>

                        </div>


                        {{-- KONTEN --}}
                        <div class="md:col-span-3 p-6 md:p-10">


                            {{-- Label --}}
                            <p class="text-sm font-semibold text-blue-600">
                                Rekomendasi Terbaik
                            </p>


                            {{-- Nama --}}
                            <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 mt-1">
                                {{ $topDestinasiNama ?? '-' }}
                            </h2>


                            {{-- Lokasi --}}
                            <p class="text-slate-600 mt-2 flex items-center gap-2">

                                <svg
                                    class="w-5 h-5 text-blue-600 shrink-0"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                    </path>

                                </svg>

                                <span class="text-sm">
                                    {{ $topLokasi }}
                                </span>

                            </p>


                            {{-- Score --}}
                            <div class="mt-5">

                                <span
                                    class="inline-flex
                                           items-center
                                           gap-2
                                           bg-blue-600
                                           text-white
                                           px-4 py-2
                                           rounded-full
                                           font-bold
                                           shadow-md">

                                    <span class="text-sm">
                                        Skor
                                    </span>

                                    <span class="text-sm">
                                        {{ $topPersen }}%
                                    </span>

                                </span>

                            </div>


                            {{-- Deskripsi --}}
                            @if($topDesc)

                                <p class="text-slate-600 leading-relaxed mt-5 line-clamp-4">
                                    {{ $topDesc }}
                                </p>

                            @else

                                <p class="text-slate-500 italic mt-5">
                                    Deskripsi belum tersedia.
                                </p>

                            @endif


                            {{-- Actions --}}
                            <div class="flex flex-wrap gap-3 mt-7">

                                <a
                                    href="{{ route('destinasi.show', $topDestinasiId) }}"
                                    class="inline-flex
                                           items-center
                                           justify-center
                                           px-5 py-3
                                           rounded-xl
                                           bg-blue-600
                                           text-white
                                           font-semibold
                                           hover:bg-blue-700
                                           transition
                                           shadow-md">

                                    Lihat Detail

                                </a>


                                <a
                                    href="{{ route('forward.start') }}"
                                    class="inline-flex
                                           items-center
                                           justify-center
                                           px-5 py-3
                                           rounded-xl
                                           bg-white
                                           text-blue-600
                                           font-semibold
                                           border border-blue-200
                                           hover:bg-blue-50
                                           hover:border-blue-300
                                           transition">

                                    Ubah Preferensi

                                </a>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =====================================================
                     DAFTAR REKOMENDASI
                ====================================================== --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">

                    @foreach(array_slice($hasilList, 0, 6) as $index => $item)

                        @php
                            $dest = data_get($item, 'destinasi');

                            $destId =
                                data_get($item, 'destinasi_id')
                                ?? data_get($dest, 'id');

                            $destNama =
                                data_get($item, 'destinasi_nama')
                                ?? data_get($dest, 'nama');

                            $destLokasi =
                                data_get($dest, 'lokasi')
                                ?? data_get($item, 'lokasi')
                                ?? '-';

                            $scoreRaw = (float) (
                                data_get($item, 'score_final')
                                ?? data_get($item, 'score')
                                ?? 0
                            );

                            $persen = (int) round($scoreRaw * 100);

                            $isTop = ($index === 0);

                            $gambar =
                                data_get($dest, 'gambar_url')
                                ?? asset('images/placeholder.jpg');

                            if (!$destId) {
                                continue;
                            }
                        @endphp


                        {{-- Card --}}
                        <div
                            class="group
                                   bg-white
                                   rounded-3xl
                                   overflow-hidden
                                   border border-blue-100
                                   shadow-lg
                                   hover:shadow-xl
                                   hover:-translate-y-1
                                   transition-all duration-300">


                            {{-- GAMBAR --}}
                            <div class="relative h-48 overflow-hidden">

                                <img
                                    src="{{ $gambar }}"
                                    alt="{{ $destNama ?? 'Destinasi' }}"
                                    class="w-full h-full object-cover
                                           group-hover:scale-105
                                           transition-transform duration-500"
                                    loading="lazy"
                                    onerror="this.onerror=null;this.src='{{ asset('images/placeholder.jpg') }}';">


                                {{-- Overlay --}}
                                <div class="absolute inset-0 bg-slate-900/20"></div>


                                {{-- Ranking --}}
                                <div class="absolute top-4 left-4">

                                    <span
                                        class="inline-flex
                                               items-center
                                               gap-2
                                               px-3 py-1
                                               rounded-full
                                               text-xs
                                               font-bold
                                               bg-blue-600
                                               text-white
                                               shadow-md">

                                        #{{ $index + 1 }}

                                        @if($isTop)
                                            <span>
                                                Terbaik
                                            </span>
                                        @endif

                                    </span>

                                </div>


                                {{-- Persentase --}}
                                <div class="absolute top-4 right-4">

                                    <span
                                        class="inline-flex
                                               items-center
                                               bg-white
                                               text-blue-600
                                               px-3 py-1
                                               rounded-full
                                               text-sm
                                               font-bold
                                               shadow-md">

                                        {{ $persen }}%

                                    </span>

                                </div>

                            </div>


                            {{-- Konten --}}
                            <div class="p-6">


                                {{-- Nama --}}
                                <h3
                                    class="text-lg sm:text-xl
                                           font-extrabold
                                           text-slate-900
                                           leading-tight
                                           line-clamp-1">

                                    {{ $destNama ?? '-' }}

                                </h3>


                                {{-- Lokasi --}}
                                <p
                                    class="text-slate-500
                                           mt-2
                                           text-sm
                                           flex
                                           items-center
                                           gap-2">

                                    <svg
                                        class="w-4 h-4 text-blue-600 shrink-0"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>

                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                        </path>

                                    </svg>

                                    <span>
                                        {{ $destLokasi }}
                                    </span>

                                </p>


                                {{-- Score --}}
                                <p class="text-xs text-slate-400 mt-3">
                                    Score: {{ number_format($scoreRaw, 3) }}
                                </p>


                                {{-- Actions --}}
                                <div class="mt-5 flex flex-wrap gap-3">

                                    <a
                                        href="{{ route('destinasi.show', $destId) }}"
                                        class="inline-flex
                                               items-center
                                               justify-center
                                               px-4 py-2
                                               rounded-xl
                                               bg-blue-600
                                               text-white
                                               font-semibold
                                               hover:bg-blue-700
                                               transition">

                                        Lihat Detail

                                    </a>


                                    <a
                                        href="{{ route('forward.start') }}"
                                        class="inline-flex
                                               items-center
                                               justify-center
                                               px-4 py-2
                                               rounded-xl
                                               bg-white
                                               text-blue-600
                                               font-semibold
                                               border border-blue-200
                                               hover:bg-blue-50
                                               hover:border-blue-300
                                               transition">

                                        Ubah Preferensi

                                    </a>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>



                {{-- =====================================================
                     REKOMENDASI TERATAS
                ====================================================== --}}
                <div
                    class="bg-blue-100
                           rounded-3xl
                           p-8
                           text-center
                           mb-8
                           border border-blue-200">

                    <h3 class="text-2xl font-extrabold text-slate-900 mb-5">
                        Rekomendasi Teratas Untukmu
                    </h3>


                    <div class="flex flex-wrap justify-center gap-3">

                        @foreach(array_slice($hasilList, 0, 6) as $index => $item)

                            @php
                                $destNama =
                                    data_get($item, 'destinasi_nama')
                                    ?? data_get($item, 'destinasi.nama');
                            @endphp


                            @if($destNama)

                                <span
                                    class="bg-white
                                           text-blue-600
                                           px-4 py-2
                                           rounded-full
                                           font-semibold
                                           border border-blue-200
                                           shadow-sm">

                                    #{{ $index + 1 }} {{ $destNama }}

                                </span>

                            @endif

                        @endforeach

                    </div>


                    <p class="text-slate-600 mt-5 text-lg">
                        Konsultasi ulang untuk mencoba kombinasi preferensi lain.
                    </p>

                </div>


            @else

                {{-- =====================================================
                     EMPTY STATE
                ====================================================== --}}
                <div
                    class="bg-white
                           rounded-3xl
                           shadow-xl
                           p-12
                           text-center
                           border border-blue-100">

                    <svg
                        class="w-24 h-24 mx-auto mb-6 text-blue-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>

                    </svg>


                    <h3 class="text-2xl font-extrabold text-slate-900 mb-4">
                        Oops! Tidak Ada Destinasi yang Cocok
                    </h3>


                    <p class="text-slate-600 mb-6">
                        Silakan coba kombinasi preferensi lain untuk menemukan destinasi yang sesuai.
                    </p>


                    <div class="flex justify-center">

                        <a
                            href="{{ route('forward.start') }}"
                            class="inline-flex
                                   items-center
                                   justify-center
                                   px-6 py-3
                                   rounded-xl
                                   bg-blue-600
                                   text-white
                                   font-semibold
                                   hover:bg-blue-700
                                   transition
                                   shadow-md">

                            Konsultasi Ulang

                        </a>

                    </div>

                </div>

            @endif



            {{-- =========================================================
                 BOTTOM BUTTONS
            ========================================================== --}}
            <div class="flex flex-wrap gap-4 justify-center mt-10">

                <a
                    href="{{ route('forward.start') }}"
                    class="bg-blue-600
                           text-white
                           px-8 py-4
                           rounded-xl
                           hover:bg-blue-700
                           font-semibold
                           transition
                           shadow-md">

                    Konsultasi Ulang

                </a>


                <a
                    href="{{ route('beranda') }}"
                    class="bg-white
                           text-blue-600
                           px-8 py-4
                           rounded-xl
                           hover:bg-blue-50
                           font-semibold
                           transition
                           border border-blue-200
                           shadow-md">

                    Kembali ke Beranda

                </a>

            </div>

        </div>

    </div>

</body>

</html>