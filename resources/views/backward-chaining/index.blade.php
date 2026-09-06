<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backward Chaining - Pilih Destinasi</title>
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

        <div class="relative mx-auto w-full max-w-6xl px-4 py-10 md:py-14">
            {{-- Top bar --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('beranda') }}"
                    class="inline-flex items-center gap-2 text-sm text-white/70 hover:text-white transition">
                    ← Kembali ke Beranda
                </a>

                <div class="text-sm text-white/60">
                    Backward Chaining
                </div>
            </div>

            {{-- Main glass card --}}
            <div class="mt-6 rounded-3xl border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl">
                <div class="p-6 md:p-10">
                    <div class="text-center">
                        <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                            Pilih Destinasi Wisata
                        </h2>

                        <p class="mt-3 text-sm md:text-base text-white/65">
                            Pilih destinasi yang kamu minati untuk melihat apakah sesuai dengan preferensi kamu.
                        </p>
                    </div>

                    {{-- Grid card --}}
                    <div class="mt-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @forelse($daftarDestinasi as $destinasi)
                        @php
                        // Asumsi: kolom gambar menyimpan path seperti "destinasi/namafile.jpg"
                        // (tanpa "storage/"). Karena file ada di public/storage/destinasi/...
                        $img = !empty($destinasi->gambar)
                        ? asset('storage/' . ltrim($destinasi->gambar, '/'))
                        : asset('images/placeholder-destinasi.jpg'); // taruh file ini di public/images
                        @endphp

                        <div
                            class="group relative overflow-hidden rounded-2xl border border-white/12 bg-white/5
                       transition duration-300
                       hover:-translate-y-0.5 hover:bg-white/8 hover:border-white/20 hover:shadow-lg hover:shadow-black/30">
                            {{-- glow --}}
                            <span class="pointer-events-none absolute inset-0 rounded-2xl opacity-0 transition duration-300 group-hover:opacity-100"
                                style="background: radial-gradient(650px circle at 18% 0%, rgba(16,185,129,.12), transparent 60%);"></span>

                            {{-- Image --}}
                            <div class="relative">
                                <div class="aspect-[16/9] w-full overflow-hidden border-b border-white/10 bg-white/5">
                                    <img src="{{ $img }}"
                                        alt="Foto {{ $destinasi->nama }}"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]" />
                                </div>

                                {{-- Content --}}
                                <div class="p-5">
                                    <h3 class="text-lg font-bold text-white/95">
                                        {{ $destinasi->nama }}
                                    </h3>

                                    <p class="mt-2 text-sm text-white/70">
                                        <span class="font-semibold text-white/80">Kategori:</span>
                                        {{ $destinasi->kategori?->nama ?? '-' }}
                                    </p>

                                    <p class="mt-3 text-sm text-white/65">
                                        {{ \Illuminate\Support\Str::limit($destinasi->deskripsi, 110) }}
                                    </p>

                                    <p class="mt-3 text-sm text-white/70">
                                        <span class="font-semibold text-white/80">Lokasi:</span>
                                        {{ $destinasi->lokasi }}
                                    </p>

                                    <a href="{{ route('backward.pilih', $destinasi->id) }}"
                                        class="mt-5 inline-flex w-full items-center justify-center rounded-2xl px-4 py-2.5 text-sm font-semibold
                              bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-500
                              hover:brightness-110 transition shadow-lg shadow-emerald-500/20
                              focus:outline-none focus:ring-4 focus:ring-emerald-500/30">
                                        Pilih Destinasi Ini
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center text-white/70">
                            Belum ada destinasi.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <p class="mt-6 text-center text-xs text-white/55">
                Tips: pilih destinasi yang paling kamu inginkan, lalu sistem akan menanyakan kriteria pendukungnya.
            </p>
        </div>
    </div>
</body>

</html>