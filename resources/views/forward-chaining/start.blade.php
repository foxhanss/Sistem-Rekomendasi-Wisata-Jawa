<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mulai Konsultasi Wisata - TemanTrip</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-blue-50 text-slate-900">

    <div class="min-h-screen flex items-center justify-center px-4 py-12">

        <div class="relative w-full max-w-4xl">

            {{-- Header --}}
            <div class="mx-auto max-w-3xl text-center">

                {{-- Badge --}}
                <div
                    class="inline-flex items-center gap-2
                           rounded-full
                           border border-blue-200
                           bg-white
                           px-4 py-2
                           text-sm
                           font-medium
                           text-slate-700
                           shadow-sm">

                    <span class="inline-flex h-2 w-2 rounded-full bg-blue-600"></span>

                    Konsultasi cepat • 8 pertanyaan

                </div>


                {{-- Judul --}}
                <h1
                    class="mt-6
                           text-4xl md:text-6xl
                           font-extrabold
                           tracking-tight
                           text-slate-900">

                    Temukan Destinasi Wisata
                    <span class="text-blue-600">
                        Impianmu
                    </span>

                </h1>


                {{-- Deskripsi --}}
                <p
                    class="mt-4
                           text-lg md:text-xl
                           leading-relaxed
                           text-slate-600">

                    Jawab 8 pertanyaan singkat, lalu sistem akan menampilkan
                    rekomendasi destinasi yang paling cocok dengan preferensimu.

                </p>

            </div>


            {{-- Main Card --}}
            <div
                class="mt-10
                       rounded-3xl
                       border border-blue-100
                       bg-white
                       shadow-xl
                       p-6 md:p-10">


                {{-- Feature Cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-left">


                    {{-- Waktu Singkat --}}
                    <div
                        class="rounded-2xl
                               border border-slate-200
                               bg-white
                               p-5
                               transition duration-300
                               hover:-translate-y-1
                               hover:border-blue-300
                               hover:shadow-lg">

                        <div class="flex items-start gap-3">

                            <span
                                class="inline-flex
                                       h-10 w-10
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-xl
                                       bg-blue-100
                                       text-blue-600">

                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />

                                </svg>

                            </span>


                            <div>

                                <p class="text-sm font-semibold text-slate-900">
                                    Waktu singkat
                                </p>

                                <p class="mt-1 text-sm text-slate-600">
                                    Cukup isi 8 pertanyaan tanpa ribet.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Hasil Jelas --}}
                    <div
                        class="rounded-2xl
                               border border-slate-200
                               bg-white
                               p-5
                               transition duration-300
                               hover:-translate-y-1
                               hover:border-blue-300
                               hover:shadow-lg">

                        <div class="flex items-start gap-3">

                            <span
                                class="inline-flex
                                       h-10 w-10
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-xl
                                       bg-blue-100
                                       text-blue-600">

                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />

                                </svg>

                            </span>


                            <div>

                                <p class="text-sm font-semibold text-slate-900">
                                    Hasil jelas
                                </p>

                                <p class="mt-1 text-sm text-slate-600">
                                    Skor kecocokan + detail yang relevan.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Bisa Diulang --}}
                    <div
                        class="rounded-2xl
                               border border-slate-200
                               bg-white
                               p-5
                               transition duration-300
                               hover:-translate-y-1
                               hover:border-blue-300
                               hover:shadow-lg">

                        <div class="flex items-start gap-3">

                            <span
                                class="inline-flex
                                       h-10 w-10
                                       shrink-0
                                       items-center
                                       justify-center
                                       rounded-xl
                                       bg-blue-100
                                       text-blue-600">

                                <svg
                                    class="h-5 w-5"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 4v6h6M20 20v-6h-6M20 9a8 8 0 00-14.9-3M4 15a8 8 0 0014.9 3" />

                                </svg>

                            </span>


                            <div>

                                <p class="text-sm font-semibold text-slate-900">
                                    Bisa diulang
                                </p>

                                <p class="mt-1 text-sm text-slate-600">
                                    Ubah preferensi dan coba kombinasi lain.
                                </p>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Actions --}}
                <div
                    class="mt-8
                           flex flex-col
                           sm:flex-row
                           items-center
                           justify-center
                           gap-3">

                    {{-- Mulai Sekarang --}}
                    <a
                        href="{{ route('forward.pertanyaan', 1) }}"
                        class="inline-flex
                               w-full sm:w-auto
                               items-center
                               justify-center
                               rounded-2xl
                               bg-blue-600
                               px-7 py-4
                               text-base
                               font-semibold
                               text-white
                               shadow-md
                               transition
                               hover:bg-blue-700
                               hover:shadow-lg">

                        Mulai Sekarang

                        <svg
                            class="w-6 h-6 ml-2"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6" />

                        </svg>

                    </a>


                    {{-- Kembali ke Beranda --}}
                    <a
                        href="{{ route('beranda') }}"
                        class="inline-flex
                               w-full sm:w-auto
                               items-center
                               justify-center
                               gap-2
                               rounded-2xl
                               border border-blue-200
                               bg-white
                               px-7 py-4
                               text-base
                               font-semibold
                               text-blue-600
                               transition
                               hover:bg-blue-50
                               hover:border-blue-300">

                        <svg
                            class="h-5 w-5"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />

                        </svg>

                        <span>
                            Kembali ke Beranda
                        </span>

                    </a>

                </div>


                {{-- Tips --}}
                <p
                    class="mt-6
                           text-center
                           text-xs
                           text-slate-500">

                    Tips: jawaban yang lebih spesifik akan menghasilkan
                    rekomendasi yang lebih akurat.

                </p>

            </div>

        </div>

    </div>

</body>

</html>