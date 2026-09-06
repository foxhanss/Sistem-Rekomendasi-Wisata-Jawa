<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $destinasi->nama }} - TemanTrip.Id</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f3f4f6] text-slate-800">
    @php
    $kategoriNama = $destinasi->kategori?->nama ?? 'Destinasi';
    $budgetMin = is_null($destinasi->budget_min) ? null : (float) $destinasi->budget_min;
    $budgetMax = is_null($destinasi->budget_max) ? null : (float) $destinasi->budget_max;
    $fasilitasList = collect(preg_split('/\s*,\s*/', (string) $destinasi->fasilitas, -1, PREG_SPLIT_NO_EMPTY))
    ->filter()
    ->values();
    @endphp

    <!-- Hero -->
    <header class="relative overflow-hidden bg-[#667eea] text-white">
        <div class="absolute inset-0">
            <img src="{{ $destinasi->gambar_url }}" class="w-full h-full object-cover opacity-20" alt="{{ $destinasi->nama }}">
            <div class="absolute inset-0 bg-[#667eea]/85"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <a href="{{ route('destinasi.index') }}"
                class="inline-flex items-center gap-2 text-white/80 hover:text-white transition">
                ← Kembali ke daftar destinasi
            </a>

            <div class="mt-6 flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold bg-white/20 border border-white/30 px-3 py-1 rounded-full">
                        {{ $kategoriNama }}
                    </span>

                    @if(!empty($destinasi->musim_terbaik))
                    <span class="text-xs font-bold bg-emerald-500 px-3 py-1 rounded-full">
                        Musim: {{ $destinasi->musim_terbaik }}
                    </span>
                    @endif

                    @if(!empty($destinasi->lokasi))
                    <span class="text-xs font-bold bg-white/20 border border-white/30 px-3 py-1 rounded-full">
                        {{ $destinasi->lokasi }}
                    </span>
                    @endif
                </div>

                <h2 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $destinasi->nama }}
                </h2>

                @if(!empty($destinasi->deskripsi))
                <p class="text-white/90 max-w-3xl leading-relaxed">
                    {{ $destinasi->deskripsi }}
                </p>
                @endif
            </div>
        </div>
    </header>

    <!-- Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Kiri -->
            <section class="lg:col-span-2 space-y-6">
                <!-- Foto utama -->
                <div class="bg-white border border-slate-200 shadow-sm rounded-3xl overflow-hidden">
                    <img src="{{ $destinasi->gambar_url }}"
                        class="w-full h-80 object-cover"
                        alt="{{ $destinasi->nama }}"
                        loading="lazy">
                </div>

                <!-- Detail utama -->
                <div class="bg-white border border-slate-200 shadow-sm rounded-3xl p-6">
                    <h3 class="text-xl font-extrabold">Detail Destinasi</h3>

                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Kategori</div>
                            <div class="font-bold text-slate-800">{{ $kategoriNama }}</div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Lokasi</div>
                            <div class="font-bold text-slate-800">{{ $destinasi->lokasi ?? '-' }}</div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Musim terbaik</div>
                            <div class="font-bold text-slate-800">{{ $destinasi->musim_terbaik ?? '-' }}</div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Estimasi budget</div>
                            <div class="font-bold text-slate-800">
                                @if(!is_null($budgetMin) && !is_null($budgetMax))
                                Rp {{ number_format($budgetMin, 0, ',', '.') }} - Rp {{ number_format($budgetMax, 0, ',', '.') }}
                                @elseif(!is_null($budgetMin))
                                Mulai Rp {{ number_format($budgetMin, 0, ',', '.') }}
                                @elseif(!is_null($budgetMax))
                                Maks Rp {{ number_format($budgetMax, 0, ',', '.') }}
                                @else
                                -
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h4 class="font-extrabold text-lg">Deskripsi</h4>
                        @if(!empty($destinasi->deskripsi))
                        <p class="text-slate-600 mt-2 leading-relaxed">
                            {{ $destinasi->deskripsi }}
                        </p>
                        @else
                        <p class="text-slate-500 mt-2">Deskripsi belum tersedia.</p>
                        @endif
                    </div>
                </div>

                <!-- Fasilitas -->
                <div class="bg-white border border-slate-200 shadow-sm rounded-3xl p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h3 class="text-xl font-extrabold">Fasilitas</h3>
                        <span class="text-xs bg-[#667eea]/10 text-[#4f46a5] border border-[#667eea]/20 px-3 py-1 rounded-full">
                            {{ $fasilitasList->count() }} item
                        </span>
                    </div>

                    @if($fasilitasList->count() > 0)
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach($fasilitasList as $f)
                        <span class="text-sm bg-[#667eea]/10 text-[#4f46a5] border border-[#667eea]/20 px-3 py-2 rounded-2xl">
                            {{ $f }}
                        </span>
                        @endforeach
                    </div>
                    @else
                    <p class="text-slate-500 mt-4">Fasilitas belum diisi.</p>
                    @endif
                </div>
            </section>

            <!-- Kanan (card ringkas) -->
            <aside class="lg:col-span-1">
                <div class="bg-white border border-slate-200 shadow-sm rounded-3xl p-6 sticky top-24">
                    <h3 class="text-xl font-extrabold">Ringkasan</h3>

                    <div class="mt-4 space-y-3 text-slate-800">
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Nama destinasi</div>
                            <div class="font-bold">{{ $destinasi->nama }}</div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Lokasi</div>
                            <div class="font-bold">{{ $destinasi->lokasi ?? '-' }}</div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4">
                            <div class="text-slate-500 text-sm">Budget</div>
                            <div class="font-bold">
                                @if(!is_null($budgetMin) && !is_null($budgetMax))
                                Rp {{ number_format($budgetMin, 0, ',', '.') }} - Rp {{ number_format($budgetMax, 0, ',', '.') }}
                                @elseif(!is_null($budgetMin))
                                Mulai Rp {{ number_format($budgetMin, 0, ',', '.') }}
                                @elseif(!is_null($budgetMax))
                                Maks Rp {{ number_format($budgetMax, 0, ',', '.') }}
                                @else
                                -
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <a href="{{ route('destinasi.index') }}"
                            class="w-full inline-flex justify-center items-center px-5 py-3 rounded-2xl bg-[#3b82f6] hover:bg-[#2563eb] transition font-semibold shadow-sm text-white">
                            Lihat Destinasi Lain
                        </a>

                        <a href="{{ route('beranda') }}"
                            class="w-full inline-flex justify-center items-center px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 border border-slate-200 transition font-semibold text-slate-700">
                            Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</body>

</html>
