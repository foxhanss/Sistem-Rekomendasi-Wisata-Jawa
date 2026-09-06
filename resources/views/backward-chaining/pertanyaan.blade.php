<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validasi Destinasi - {{ $destinasi->nama }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-950 text-white">
    <div class="relative min-h-screen overflow-hidden">
        {{-- Background blobs --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute top-1/3 -right-24 h-96 w-96 rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="absolute -bottom-32 left-1/4 h-[28rem] w-[28rem] rounded-full bg-indigo-500/15 blur-3xl"></div>
        </div>

        <div class="relative mx-auto w-full max-w-5xl px-4 py-10 md:py-14">
            {{-- Top bar --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('backward.index') }}"
                    class="inline-flex items-center gap-2 text-sm text-white/70 hover:text-white transition">
                    ← Kembali ke Daftar Destinasi
                </a>

                <div class="text-sm text-white/60">
                    Backward Chaining
                </div>
            </div>

            {{-- Main glass card --}}
            <div class="mt-6 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl">
                <div class="p-6 md:p-10">
                    {{-- Header --}}
                    <div class="text-center">
                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                            {{ $destinasi->nama }}
                        </h2>

                        <p class="mt-2 text-sm md:text-base text-white/65">
                            {{ $destinasi->lokasi }}
                        </p>

                        <div class="mx-auto mt-5 max-w-3xl rounded-2xl border border-blue-500/20 bg-gradient-to-r from-blue-600/35 to-indigo-600/25 px-5 py-5">
                            <p class="text-sm text-white/75">
                                Jawab pertanyaan berikut untuk memvalidasi apakah destinasi ini sesuai dengan preferensi Anda.
                            </p>
                        </div>

                        <p class="mt-4 text-sm text-white/65">Kamu bisa memilih lebih dari satu opsi.</p>
                    </div>

                    {{-- Form --}}
                    <form action="{{ route('backward.proses', $destinasi->id) }}" method="POST" class="mt-8">
                        @csrf

                        {{-- Options (dibuat sama seperti forward chaining) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($daftarGejala as $gejala)
                            @php $id = 'gejala_'.$gejala->id; @endphp

                            <div class="group relative">
                                <input id="{{ $id }}"
                                    name="gejala[]"
                                    type="checkbox"
                                    value="{{ $gejala->id }}"
                                    class="peer sr-only">

                                <label for="{{ $id }}"
                                    class="group relative flex items-start justify-between gap-4 rounded-2xl
                                              border border-white/12 bg-white/5 px-5 py-5 cursor-pointer select-none
                                              transition duration-300
                                              hover:-translate-y-0.5 hover:bg-white/8 hover:border-white/20 hover:shadow-lg hover:shadow-black/30
                                              peer-checked:border-emerald-300/45 peer-checked:bg-emerald-500/12 peer-checked:ring-2 peer-checked:ring-emerald-400/25">

                                    <div class="flex items-start gap-3">
                                        {{-- Badge + ceklis (SAMA) --}}
                                        <span
                                            class="mt-0.5 relative inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                                   bg-white/8 ring-1 ring-white/10
                                                   transition duration-300
                                                   group-has-[input:checked]:bg-emerald-500/22
                                                   group-has-[input:checked]:ring-emerald-200/35
                                                   group-has-[input:checked]:scale-110">
                                            {{-- check icon pop --}}
                                            <svg
                                                class="relative h-5 w-5 text-white/60 transition duration-300
                                                       group-has-[input:checked]:text-emerald-100
                                                       group-has-[input:checked]:scale-125"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4" />
                                            </svg>

                                            {{-- ring glow kecil --}}
                                            <span class="pointer-events-none absolute inset-0 rounded-xl opacity-0 transition duration-300
                                                         group-has-[input:checked]:opacity-100"
                                                style="background: radial-gradient(140px circle at 30% 25%, rgba(16,185,129,.35), transparent 60%);"></span>
                                        </span>

                                        <div>
                                            <div class="text-base md:text-lg font-semibold text-white/90 transition
                                                        group-has-[input:checked]:text-white">
                                                {{ $gejala->nama }}
                                            </div>
                                            <div class="mt-1 text-sm text-white/60">
                                                {{ $gejala->pertanyaan }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- indikator kanan (SAMA) --}}
                                    <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-white/20 transition duration-300
                                                 group-has-[input:checked]:bg-emerald-400 group-has-[input:checked]:scale-150"></span>

                                    {{-- glow card (SAMA) --}}
                                    <span class="pointer-events-none absolute inset-0 rounded-2xl opacity-0 transition duration-300
                                                 group-has-[input:checked]:opacity-100"
                                        style="background: radial-gradient(650px circle at 18% 0%, rgba(16,185,129,.16), transparent 60%);"></span>
                                </label>
                            </div>
                            @endforeach
                        </div>

                        {{-- Actions --}}
                        <div class="mt-8 flex flex-col sm:flex-row items-center gap-3">
                            <a href="{{ route('backward.index') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center rounded-2xl px-6 py-3 text-sm font-semibold
                                  bg-white/5 border border-white/15 text-white/80 hover:bg-white/10 transition">
                                ← Kembali
                            </a>

                            <button type="submit"
                                class="w-full sm:flex-1 inline-flex items-center justify-center rounded-2xl px-6 py-3 text-sm font-semibold
                                       bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-500
                                       hover:brightness-110 transition shadow-lg shadow-emerald-500/20
                                       focus:outline-none focus:ring-4 focus:ring-emerald-500/30">
                                Validasi Destinasi
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                </svg>
                            </button>
                        </div>

                        <p class="mt-5 text-center text-xs text-white/55">
                            Tips: pilih kondisi yang paling sesuai agar hasil validasi lebih akurat.
                        </p>
                    </form>
                </div>
            </div>

            <div class="text-center mt-6">
                <a href="{{ route('beranda') }}" class="text-white/55 hover:text-white transition">
                    ← Batalkan dan Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>

</html>