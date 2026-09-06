<x-guest-layout>
    <div class="relative min-h-screen overflow-hidden bg-slate-950 text-white">
        {{-- Background blobs --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-28 -left-28 h-96 w-96 rounded-full bg-indigo-500/20 blur-3xl"></div>
            <div class="absolute top-1/3 -right-28 h-[30rem] w-[30rem] rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/4 h-[34rem] w-[34rem] rounded-full bg-blue-500/15 blur-3xl"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-white/0 via-white/0 to-white/5"></div>
        </div>

        {{-- Content --}}
        <div class="relative flex min-h-screen items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                {{-- Header --}}
                <div class="mb-6 text-center">
                    {{-- Logo text gradient (seperti gambar) --}}
                    <h1 class="inline-block text-3xl sm:text-4xl font-black tracking-tight
                               bg-clip-text text-transparent bg-gradient-to-r
                               from-blue-400 via-indigo-400 to-violet-400">
                        TemanTrip.Id
                    </h1>

                    <p class="mt-2 text-sm text-white/70">
                        Buat akun baru untuk mengakses layanan kami.
                    </p>
                </div>

                {{-- Card --}}
                <div class="rounded-3xl border border-white/10 bg-white/5 shadow-2xl backdrop-blur-xl">
                    <div class="p-7 sm:p-9">
                        <form method="POST" action="{{ route('register') }}" class="space-y-4">
                            @csrf

                            {{-- Name --}}
                            <div>
                                <x-input-label for="name" :value="__('Nama Lengkap')" />
                                <x-text-input
                                    id="name"
                                    class="mt-1 block w-full bg-white/90 text-slate-900 placeholder:text-slate-400 border border-white/20 focus:border-indigo-400 focus:ring-indigo-400"
                                    type="text"
                                    name="name"
                                    :value="old('name')"
                                    required
                                    autofocus
                                    autocomplete="name"
                                    placeholder="Masukkan nama lengkap" />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            {{-- Email --}}
                            <div>
                                <x-input-label for="email" :value="__('Email')" />
                                <x-text-input
                                    id="email"
                                    class="mt-1 block w-full bg-white/90 text-slate-900 placeholder:text-slate-400 border border-white/20 focus:border-indigo-400 focus:ring-indigo-400"
                                    type="email"
                                    name="email"
                                    :value="old('email')"
                                    required
                                    autocomplete="username"
                                    placeholder="contoh: user@temantrip.id" />
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            {{-- Password --}}
                            <div>
                                <x-input-label for="password" :value="__('Password')" />
                                <x-text-input
                                    id="password"
                                    class="mt-1 block w-full bg-white/90 text-slate-900 placeholder:text-slate-400 border border-white/20 focus:border-indigo-400 focus:ring-indigo-400"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Minimal 8 karakter" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            {{-- Confirm Password --}}
                            <div>
                                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" />
                                <x-text-input
                                    id="password_confirmation"
                                    class="mt-1 block w-full bg-white/90 text-slate-900 placeholder:text-slate-400 border border-white/20 focus:border-indigo-400 focus:ring-indigo-400"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password" />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>


                            {{-- Info --}}
                            <div class="rounded-2xl border border-yellow-400/25 bg-yellow-500/10 px-4 py-3 text-sm text-yellow-100">
                                <p class="leading-relaxed">
                                    <span class="font-semibold">Catatan:</span>
                                    Akun yang didaftar melalui form ini akan memiliki role <span class="font-semibold">user</span>.
                                    Untuk menjadi admin, hubungi administrator.
                                </p>
                            </div>

                            <div class="pt-2 space-y-3">
                                <x-primary-button class="w-full justify-center">
                                    {{ __('Daftar') }}
                                </x-primary-button>

                                <a href="{{ route('login') }}"
                                    class="block w-full text-center rounded-md border border-white/10 bg-white/5 px-4 py-2 text-sm
                                        text-white/80 hover:bg-white/10 transition">
                                    Sudah punya akun? Login
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-5 text-center">
                    <a href="{{ route('beranda') }}" class="text-sm text-white/60 hover:text-white transition">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>