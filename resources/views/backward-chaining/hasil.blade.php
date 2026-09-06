<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Validasi - {{ $destinasi->nama }}</title>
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

                        {{-- Status badge --}}
                        <div class="mt-6 flex justify-center">
                            @if($validasi)
                            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-300/25 bg-emerald-500/10 px-4 py-2 text-sm text-emerald-100">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                Valid: destinasi sesuai preferensi
                            </span>
                            @else
                            <span class="inline-flex items-center gap-2 rounded-full border border-yellow-300/25 bg-yellow-500/10 px-4 py-2 text-sm text-yellow-100">
                                <span class="h-2.5 w-2.5 rounded-full bg-yellow-400"></span>
                                Belum valid: kecocokan rendah
                            </span>
                            @endif
                        </div>

                        <div class="mx-auto mt-6 max-w-3xl rounded-2xl border border-blue-500/20 bg-gradient-to-r from-blue-600/35 to-indigo-600/25 px-5 py-5">
                            <p class="text-sm text-white/75">
                                Tingkat kesesuaian dihitung dari rule yang paling kuat untuk destinasi ini.
                            </p>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-6">
                        {{-- Deskripsi --}}
                        <div class="lg:col-span-2 rounded-2xl border border-white/10 bg-white/5 p-6">
                            <h3 class="text-lg font-semibold text-white/90">Ringkasan Destinasi</h3>
                            <p class="mt-3 text-sm text-white/70 leading-relaxed">
                                {{ $destinasi->deskripsi }}
                            </p>

                            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <div class="text-xs text-white/55">Budget</div>
                                    <div class="mt-1 text-sm font-semibold text-white/90">
                                        Rp {{ number_format($destinasi->budget_min, 0, ',', '.') }}
                                        - Rp {{ number_format($destinasi->budget_max, 0, ',', '.') }}
                                    </div>
                                </div>

                                <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                                    <div class="text-xs text-white/55">Musim Terbaik</div>
                                    <div class="mt-1 text-sm font-semibold text-white/90">
                                        {{ $destinasi->musim_terbaik }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Skor --}}
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-6">
                            <h3 class="text-lg font-semibold text-white/90">Hasil Validasi</h3>

                            <div class="mt-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-white/70">Tingkat Kesesuaian</span>
                                    <span class="text-sm font-bold {{ $validasi ? 'text-emerald-200' : 'text-yellow-200' }}">
                                        {{ $persentase }}%
                                    </span>
                                </div>

                                <div class="mt-3 h-2.5 w-full rounded-full bg-white/10 overflow-hidden">
                                    <div class="h-2.5 rounded-full {{ $validasi ? 'bg-emerald-500' : 'bg-yellow-500' }}"
                                        style="width: {{ max(0, min(100, $persentase)) }}%"></div>
                                </div>

                                <p class="mt-2 text-xs text-white/55">
                                    {{ $gejala_cocok }} dari {{ $total_gejala }} kriteria terpenuhi
                                </p>

                                {{-- Optional: kalau kamu kirim metrik grup dari controller --}}
                                @isset($total_grup)
                                <p class="mt-1 text-xs text-white/55">
                                    {{ $grup_cocok ?? 0 }} dari {{ $total_grup }} kategori terpenuhi
                                </p>
                                @endisset
                            </div>

                            <div class="mt-6 rounded-xl border border-white/10 bg-white/5 p-4">
                                <p class="text-sm font-semibold {{ $validasi ? 'text-emerald-100' : 'text-yellow-100' }}">
                                    @if($validasi)
                                    ✓ Destinasi ini sangat sesuai dengan preferensi Anda.
                                    @elseif($persentase >= 50)
                                    Destinasi ini cukup sesuai, pertimbangkan beberapa preferensi lain.
                                    @else
                                    Destinasi ini kurang sesuai dengan preferensi Anda.
                                    @endif
                                </p>
                                <p class="mt-2 text-xs text-white/55">
                                    Saran: coba validasi destinasi lain untuk membandingkan hasil.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="mt-10 flex flex-col sm:flex-row items-center gap-3">
                        <a href="{{ route('backward.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center rounded-2xl px-6 py-3 text-sm font-semibold
                                  bg-white/5 border border-white/15 text-white/80 hover:bg-white/10 transition">
                            Coba Destinasi Lain
                        </a>

                        <a href="{{ route('beranda') }}"
                            class="w-full sm:flex-1 inline-flex items-center justify-center rounded-2xl px-6 py-3 text-sm font-semibold
                                  bg-gradient-to-r from-blue-500 via-blue-600 to-indigo-500
                                  hover:brightness-110 transition shadow-lg shadow-blue-500/20
                                  focus:outline-none focus:ring-4 focus:ring-blue-500/30">
                            Kembali ke Beranda
                        </a>
                    </div>

                    <p class="mt-6 text-center text-xs text-white/55">
                        Tips: tingkat kesesuaian dipengaruhi oleh kecocokan gejala terhadap rule destinasi.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>

</html>