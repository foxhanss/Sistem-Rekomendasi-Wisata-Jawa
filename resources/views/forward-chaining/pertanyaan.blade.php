<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Pertanyaan - {{ $pertanyaan->pertanyaan ?? 'Konsultasi' }}
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-blue-50 text-slate-900">

    <div class="min-h-screen">

        <div class="relative mx-auto w-full max-w-5xl px-4 py-10 md:py-14">


            {{-- Top Bar --}}
            <div class="flex items-center justify-between gap-4">

                <a
                    href="{{ route('forward.start') }}"
                    class="inline-flex items-center gap-2
                           text-sm
                           font-medium
                           text-blue-600
                           transition
                           hover:text-blue-700">

                    <svg
                        class="h-4 w-4"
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
                        Ulangi Forward Chaining
                    </span>

                </a>


                <div class="text-sm font-medium text-slate-600">
                    Forward Chaining
                </div>

            </div>


            {{-- Main Card --}}
            <div
                class="mt-6
                       rounded-3xl
                       border border-blue-100
                       bg-white
                       shadow-xl">

                <div class="p-6 md:p-10">


                    {{-- Header --}}
                    <div class="text-center">

                        {{-- Progress --}}
                        <div
                            class="inline-flex
                                   items-center
                                   gap-2
                                   rounded-full
                                   border border-blue-200
                                   bg-blue-50
                                   px-4 py-2
                                   text-xs
                                   font-medium
                                   text-slate-700">

                            Pertanyaan

                            <span class="font-bold text-blue-600">
                                {{ $step ?? 1 }}
                            </span>

                            /

                            {{ $totalPertanyaan ?? 1 }}

                        </div>


                        {{-- Judul Pertanyaan --}}
                        <h2
                            class="mt-4
                                   text-3xl md:text-4xl
                                   font-extrabold
                                   tracking-tight
                                   text-slate-900">

                            {{ $pertanyaan->pertanyaan ?? 'Pertanyaan tidak ditemukan' }}

                        </h2>


                        {{-- Informasi --}}
                        <div
                            class="mx-auto
                                   mt-5
                                   max-w-3xl
                                   rounded-2xl
                                   border border-blue-200
                                   bg-blue-50
                                   px-5 py-5">

                            <p class="text-sm text-slate-700">
                                Pilih jawaban yang paling sesuai dengan preferensi Anda.
                            </p>

                        </div>


                        {{-- Single / Multiple --}}
                        <p class="mt-4 text-sm text-slate-500">

                            @if(($pertanyaan->multi ?? false) === true)

                                Kamu bisa memilih lebih dari satu opsi.

                            @else

                                Kamu hanya bisa memilih satu opsi.

                            @endif

                        </p>


                        {{-- Error --}}
                        @if ($errors->any())

                            <div
                                class="mx-auto
                                       mt-4
                                       max-w-3xl
                                       rounded-2xl
                                       border border-red-200
                                       bg-red-50
                                       px-5 py-4
                                       text-left
                                       text-sm
                                       text-red-700">

                                <ul class="list-disc pl-5">

                                    @foreach ($errors->all() as $error)

                                        <li>
                                            {{ $error }}
                                        </li>

                                    @endforeach

                                </ul>

                            </div>

                        @endif

                    </div>


                    {{-- Form --}}
                    <form
                        action="{{ route('forward.simpan', $step ?? 1) }}"
                        method="POST"
                        class="mt-8">

                        @csrf


                        {{-- Options --}}
                        <div
                            class="grid
                                   grid-cols-1
                                   gap-4
                                   sm:grid-cols-2
                                   lg:grid-cols-3">

                            @forelse($pilihan ?? [] as $p)

                                @php
                                    $id = 'opsi_' . $p->id;
                                    $checked = in_array($p->id, $selectedIds ?? []);
                                @endphp


                                <div class="group relative">

                                    {{-- Checkbox --}}
                                    @if(($pertanyaan->multi ?? false) === true)

                                        <input
                                            id="{{ $id }}"
                                            name="gejala_id[]"
                                            type="checkbox"
                                            value="{{ $p->id }}"
                                            class="peer sr-only"
                                            {{ $checked ? 'checked' : '' }}>

                                    @else

                                        <input
                                            id="{{ $id }}"
                                            name="gejala_id"
                                            type="radio"
                                            value="{{ $p->id }}"
                                            class="peer sr-only"
                                            {{ $checked ? 'checked' : '' }}>

                                    @endif


                                    {{-- Option --}}
                                    <label
                                        for="{{ $id }}"
                                        class="relative
                                               flex
                                               items-start
                                               justify-between
                                               gap-4
                                               rounded-2xl
                                               border border-slate-200
                                               bg-white
                                               px-5 py-5
                                               cursor-pointer
                                               select-none
                                               transition duration-300

                                               hover:-translate-y-0.5
                                               hover:border-blue-300
                                               hover:bg-blue-50
                                               hover:shadow-md

                                               peer-checked:border-blue-500
                                               peer-checked:bg-blue-50
                                               peer-checked:ring-2
                                               peer-checked:ring-blue-200">


                                        <div class="flex items-start gap-3">

                                            {{-- Icon --}}
                                            <span
                                                class="mt-0.5
                                                       relative
                                                       inline-flex
                                                       h-11 w-11
                                                       shrink-0
                                                       items-center
                                                       justify-center
                                                       rounded-xl
                                                       bg-blue-50
                                                       ring-1
                                                       ring-blue-100
                                                       text-blue-600
                                                       transition
                                                       duration-300
                                                       peer-checked:bg-blue-100">

                                                <svg
                                                    class="h-5 w-5"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor">

                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M9 12l2 2 4-4" />

                                                </svg>

                                            </span>


                                            {{-- Text --}}
                                            <div class="min-w-0">

                                                <div
                                                    class="text-base
                                                           font-semibold
                                                           text-slate-900
                                                           break-words">

                                                    {{ $p->nama }}

                                                </div>


                                                <div
                                                    class="mt-1
                                                           text-sm
                                                           text-slate-500">

                                                    {{ $p->pertanyaan ?? 'Pilih opsi ini jika sesuai.' }}

                                                </div>

                                            </div>

                                        </div>


                                        {{-- Indicator --}}
                                        <span
                                            class="mt-1
                                                   h-3 w-3
                                                   shrink-0
                                                   rounded-full
                                                   bg-slate-200
                                                   transition
                                                   duration-300">

                                        </span>

                                    </label>

                                </div>

                            @empty

                                <div
                                    class="col-span-full
                                           py-8
                                           text-center
                                           text-slate-500">

                                    Tidak ada pilihan jawaban untuk pertanyaan ini.

                                </div>

                            @endforelse

                        </div>


                        {{-- Actions --}}
                        <div
                            class="mt-8
                                   flex
                                   flex-col
                                   sm:flex-row
                                   items-center
                                   gap-3">


                            {{-- Ulangi --}}
                            <a
                                href="{{ route('forward.start') }}"
                                class="w-full sm:w-auto
                                       inline-flex
                                       items-center
                                       justify-center
                                       gap-2
                                       rounded-2xl
                                       border border-slate-200
                                       bg-white
                                       px-6 py-3
                                       text-sm
                                       font-semibold
                                       text-slate-700
                                       transition
                                       hover:bg-slate-50
                                       hover:border-blue-200">

                                <svg
                                    class="h-4 w-4"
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
                                    Ulangi
                                </span>

                            </a>


                            {{-- Lanjut / Lihat Hasil --}}
                            <button
                                type="submit"
                                class="w-full sm:flex-1
                                       inline-flex
                                       items-center
                                       justify-center
                                       rounded-2xl
                                       bg-blue-600
                                       px-6 py-3
                                       text-sm
                                       font-semibold
                                       text-white
                                       transition
                                       hover:bg-blue-700
                                       shadow-md
                                       hover:shadow-lg">

                                @if(($step ?? 1) < ($totalPertanyaan ?? 1))

                                    Lanjut

                                @else

                                    Lihat Hasil

                                @endif


                                <svg
                                    class="w-5 h-5 ml-2"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6" />

                                </svg>

                            </button>

                        </div>


                        {{-- Tips --}}
                        <p
                            class="mt-5
                                   text-center
                                   text-xs
                                   text-slate-500">

                            Tips: pilih kondisi yang paling sesuai agar hasil rekomendasi lebih akurat.

                        </p>

                    </form>

                </div>

            </div>


            {{-- Bottom Link --}}
            <div class="text-center mt-6">

                <a
                    href="{{ route('beranda') }}"
                    class="inline-flex
                           items-center
                           gap-2
                           text-sm
                           font-medium
                           text-blue-600
                           transition
                           hover:text-blue-700">

                    <svg
                        class="h-4 w-4"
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
                        Batalkan dan Kembali ke Beranda
                    </span>

                </a>

            </div>

        </div>

    </div>

</body>

</html>