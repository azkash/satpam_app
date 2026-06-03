<x-guest-layout>
    <div class="min-h-screen bg-slate-950 text-slate-900">
        <div class="grid min-h-screen lg:grid-cols-[1.05fr_0.95fr]">
            <section class="relative hidden overflow-hidden bg-slate-950 lg:block">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_30%_20%,rgba(14,165,233,0.32),transparent_34%),radial-gradient(circle_at_74%_74%,rgba(34,197,94,0.18),transparent_30%)]"></div>
                <div class="relative flex h-full flex-col justify-between p-12 text-white">
                    <div class="inline-flex w-fit items-center gap-3 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-sm backdrop-blur">
                        <span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                        Sistem Patroli QR & GPS
                    </div>

                    <div class="max-w-xl">
                        <h1 class="text-5xl font-semibold leading-tight tracking-normal">
                            Pantau patroli satpam dengan cepat, rapi, dan terukur.
                        </h1>
                        <p class="mt-5 text-lg leading-8 text-slate-300">
                            Checkpoint QR, validasi radius lokasi, riwayat scan, dan laporan PDF dalam satu dashboard operasional.
                        </p>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                            <div class="text-2xl font-semibold">QR</div>
                            <div class="mt-1 text-sm text-slate-300">Checkpoint unik</div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                            <div class="text-2xl font-semibold">GPS</div>
                            <div class="mt-1 text-sm text-slate-300">Validasi radius</div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/10 p-4 backdrop-blur">
                            <div class="text-2xl font-semibold">PDF</div>
                            <div class="mt-1 text-sm text-slate-300">Laporan patroli</div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="flex min-h-screen items-center justify-center bg-slate-100 px-5 py-10">
                <div class="w-full max-w-md">
                    <div class="mb-8 text-center lg:text-left">
                        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-600 text-2xl font-bold text-white shadow-lg shadow-sky-600/25 lg:mx-0">
                            S
                        </div>
                        <h2 class="text-3xl font-semibold tracking-normal text-slate-950">Masuk Satpam App</h2>
                        <p class="mt-2 text-sm text-slate-600">Gunakan akun admin atau satpam yang sudah terdaftar.</p>
                    </div>

                    <div class="rounded-3xl border border-white bg-white p-6 shadow-xl shadow-slate-200/80 sm:p-8">
                        <x-auth-session-status class="mb-4" :status="session('status')" />

                        <form method="POST" action="{{ route('login') }}" class="space-y-5">
                            @csrf

                            <div>
                                <label for="email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                <input id="email" class="block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:ring-sky-500" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@example.com">
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                                <input id="password" class="block w-full rounded-2xl border-slate-200 bg-slate-50 px-4 py-3 text-slate-900 shadow-sm focus:border-sky-500 focus:ring-sky-500" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-between gap-3">
                                <label for="remember_me" class="inline-flex items-center">
                                    <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-sky-600 shadow-sm focus:ring-sky-500" name="remember">
                                    <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
                                </label>

                                @if (Route::has('password.request'))
                                    <a class="text-sm font-medium text-sky-700 hover:text-sky-900" href="{{ route('password.request') }}">
                                        Lupa password?
                                    </a>
                                @endif
                            </div>

                            <button type="submit" class="w-full rounded-2xl bg-sky-600 px-4 py-3 font-semibold text-white shadow-lg shadow-sky-600/25 transition hover:bg-sky-700">
                                Masuk
                            </button>
                        </form>

                        @if (Route::has('register'))
                            <div class="mt-6 text-center text-sm text-slate-600">
                                Belum punya akun?
                                <a class="font-semibold text-sky-700 hover:text-sky-900" href="{{ route('register') }}">Daftar di sini</a>
                            </div>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-guest-layout>
