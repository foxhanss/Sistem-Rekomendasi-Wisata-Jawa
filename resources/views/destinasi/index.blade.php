<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Destinasi - TemanTrip.Id</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#f3f4f6] text-slate-800">

    {{-- Navbar kamu (biarkan seperti yang sekarang) --}}

    {{-- Hero --}}
    <section class="relative overflow-hidden bg-[#667eea] text-white">

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

            {{-- Judul --}}
            <div class="max-w-2xl">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight">
                    Daftar Destinasi
                </h1>
                <p class="text-white/85 mt-3">
                    Semua destinasi wisata yang tersedia di TemanTrip.Id.
                </p>
            </div>

            {{-- Action bar: tombol + search (rapih & sejajar) --}}
            <div class="mt-8 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                {{-- Tombol Beranda (kiri) --}}
                <a href="{{ route('beranda') }}" class="group w-fit">
                    <div class="rounded-full border border-white/30 bg-white/15 shadow-sm">
                        <div class="flex items-center gap-3 px-5 py-3 rounded-full transition hover:bg-white/10">
                            <span class="relative w-10 h-10 flex items-center justify-center rounded-full
                                 bg-[#3b82f6] text-transparent font-bold">
                                ⌂
                                <svg class="absolute h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#ffffff" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.125 1.125 0 0 1 1.592 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125h4.5v-6.75h3.75V21h4.5c.621 0 1.125-.504 1.125-1.125V9.75" />
                                </svg>
                            </span>
                            <span class="font-extrabold text-white">
                                Kembali ke Beranda
                            </span>
                        </div>
                    </div>
                </a>

                {{-- Search (kanan, tetap full di mobile) --}}
                <form method="GET" action="{{ route('destinasi.index') }}" class="w-full lg:max-w-3xl">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="flex-1 relative">
                            <input
                                type="text"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari nama / lokasi..."
                                class="w-full rounded-2xl bg-white border border-white px-4 py-4 pr-12
                               text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#3b82f6]">
                            <div class="absolute right-4 top-1/2 -translate-y-1/2 text-transparent">
                                ⌕
                                <svg class="absolute inset-0 m-auto h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="#94a3b8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m2.1-5.4a7.5 7.5 0 1 1-15 0 7.5 7.5 0 0 1 15 0Z" />
                                </svg>
                            </div>
                        </div>

                        <button
                            type="submit"
                            class="rounded-2xl px-7 py-4 font-bold bg-white text-[#667eea] hover:bg-slate-100 transition shadow-sm">
                            Cari
                        </button>
                    </div>

                    @if(request('q'))
                    <div class="mt-3 text-white/85 text-sm">
                        Menampilkan hasil untuk: <span class="font-semibold text-white">{{ request('q') }}</span>
                        <a href="{{ route('destinasi.index') }}" class="text-white hover:text-white/80 underline ml-2">
                            Reset
                        </a>
                    </div>
                    @endif
                </form>
            </div>
        </div>
    </section>

    {{-- Grid --}}
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        @if($destinasi->count() === 0)
        <div class="bg-white border border-slate-200 shadow-sm rounded-3xl p-10 text-center">
            <div class="text-2xl font-extrabold text-slate-800">Tidak ada destinasi ditemukan</div>
            <p class="text-slate-500 mt-2">Coba kata kunci lain atau reset pencarian.</p>
            <a href="{{ route('destinasi.index') }}"
                class="inline-flex mt-6 px-6 py-3 rounded-2xl bg-[#3b82f6] hover:bg-[#2563eb] transition font-bold text-white">
                Lihat semua destinasi
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($destinasi as $d)
            <a href="{{ route('destinasi.show', $d->id) }}"
                class="group bg-white border border-slate-200 rounded-3xl overflow-hidden
                      hover:border-[#667eea]/40 transition shadow-sm hover:shadow-md">

                {{-- Gambar --}}
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ $d->gambar_url }}"
                        alt="{{ $d->nama }}"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        loading="lazy">

                    <div class="absolute inset-0 bg-slate-900/20"></div>

                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2">
                        <div class="text-sm bg-white/90 text-slate-700 border border-white px-3 py-1 rounded-full">
                            {{ $d->kategori?->nama ?? 'Destinasi' }}
                        </div>

                        @if(!empty($d->musim_terbaik))
                        <div class="text-sm bg-emerald-500 text-white px-3 py-1 rounded-full">
                            {{ $d->musim_terbaik }}
                        </div>
                        @endif
                    </div>
                </div>

                {{-- Konten --}}
                <div class="p-5">
                    <h3 class="text-xl font-extrabold leading-snug line-clamp-1 text-slate-800">
                        {{ $d->nama }}
                    </h3>

                    <p class="text-slate-600 mt-2 line-clamp-2">
                        {{ $d->deskripsi }}
                    </p>

                    <div class="mt-4 flex items-center justify-between text-sm text-slate-500">
                        <div>
                            Lokasi: <span class="font-semibold text-slate-700">{{ $d->lokasi }}</span>
                        </div>
                        <span class="text-[#3b82f6] group-hover:text-[#2563eb] font-semibold">
                            Detail
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Footer pagination --}}
        <div class="mt-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="text-slate-600 text-sm">
                Menampilkan <span class="font-semibold text-slate-800">{{ $destinasi->firstItem() }}</span>
                sampai <span class="font-semibold text-slate-800">{{ $destinasi->lastItem() }}</span>
                dari <span class="font-semibold text-slate-800">{{ $destinasi->total() }}</span> data
            </div>

            <div class="flex justify-center sm:justify-end">
                {{ $destinasi->onEachSide(1)->links('vendor.pagination.wow') }}
            </div>
        </div>
        @endif
    </main>

</body>

</html>
