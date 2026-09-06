<x-guest-layout>
    <div class="relative min-h-screen overflow-hidden bg-slate-950 text-white">
        {{-- Background blobs --}}
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -top-28 -left-28 h-96 w-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="absolute top-1/3 -right-28 h-[30rem] w-[30rem] rounded-full bg-blue-500/20 blur-3xl"></div>
            <div class="absolute -bottom-40 left-1/4 h-[34rem] w-[34rem] rounded-full bg-indigo-500/15 blur-3xl"></div>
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
                        Masuk untuk melanjutkan konsultasi rekomendasi wisata.
                    </p>
                </div>

                {{-- Card --}}
                <div class="rounded-3xl border border-white/10 bg-white/5 shadow-2xl backdrop-blur-xl">
                    <div class="p-7 sm:p-9">
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        @if(session('error'))
                        <div class="mb-4 rounded-xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm text-red-100">
                            {{ session('error') }}
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}" class="space-y-4">
                            @csrf

                            <input type="hidden" name="login_as" id="login_as" value="user">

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
                                    autofocus
                                    autocomplete="username"
                                    placeholder="nama@email.com" />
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
                                    autocomplete="current-password"
                                    placeholder="Masukkan password" />
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>


                            {{-- Remember + Forgot --}}
                            <div class="flex items-center justify-between pt-1">
                                <label for="remember_me" class="inline-flex items-center gap-2">
                                    <input
                                        id="remember_me"
                                        type="checkbox"
                                        class="rounded border-white/20 bg-white/10 text-indigo-500 shadow-sm
                                               focus:ring-indigo-500 focus:ring-offset-0"
                                        name="remember">
                                    <span class="text-sm text-white/70">{{ __('Remember me') }}</span>
                                </label>

                                @if (Route::has('password.request'))
                                <a class="text-sm text-white/70 hover:text-white underline underline-offset-4"
                                    href="{{ route('password.request') }}">
                                    {{ __('Forgot your password?') }}
                                </a>
                                @endif
                            </div>

                            {{-- Buttons --}}
                            <div class="pt-2 space-y-3">
                                <x-primary-button
                                    type="submit"
                                    class="w-full justify-center"
                                    onclick="document.getElementById('login_as').value='user'">
                                    {{ __('Login sebagai User') }}
                                </x-primary-button>

                                <button
                                    type="submit"
                                    onclick="document.getElementById('login_as').value='admin'"
                                    class="w-full inline-flex items-center justify-center rounded-md px-4 py-2 text-sm font-semibold
                                           border border-emerald-400/30 bg-emerald-500/15 text-emerald-100
                                           hover:bg-emerald-500/25 transition
                                           focus:outline-none focus:ring-2 focus:ring-emerald-400 focus:ring-offset-0">
                                    Login sebagai Admin
                                </button>

                                <p class="text-center text-xs text-white/55">
                                    Tips: jika memilih “Login sebagai Admin” tapi akun bukan admin, sistem akan menolak.
                                </p>
                            </div>
                        </form>

                        <div class="mt-6 text-center text-sm text-white/70">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="text-white hover:underline underline-offset-4">
                                Daftar
                            </a>
                        </div>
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