@extends('layouts.app', ['title' => 'Daftar Akun — BOWO'])

@section('body')
    <main class="min-h-screen bg-[#F5F4EE] flex flex-col items-center justify-center px-4 py-8 sm:px-6">
        <div class="w-full max-w-xl space-y-5">
            <div class="flex items-center justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-stone-600 hover:text-stone-900 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-6 sm:p-8 space-y-6">
                <div class="flex items-center gap-3">
                    <a href="{{ route('home') }}" class="shrink-0">
                        <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-10 w-10 object-contain">
                    </a>
                    <div>
                        <h1 class="font-display text-2xl font-extrabold tracking-tight text-stone-900">Daftar Akun Nasabah</h1>
                        <p class="text-xs sm:text-sm text-stone-500">Buat akun untuk mencatat setoran dan saldo Anda.</p>
                    </div>
                </div>

                @if(session('error'))
                    <div role="alert" data-flash-alert class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3">
                        <span class="font-medium">{{ session('error') }}</span>
                        <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-rose-700 hover:text-rose-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div role="alert" data-flash-alert class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-start justify-between gap-3">
                        <ul class="list-disc pl-4 space-y-0.5 font-medium">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-rose-700 hover:text-rose-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                    </div>
                @endif

                @if(session('warning'))
                    <div role="alert" data-flash-alert class="bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3">
                        <span class="font-medium">{{ session('warning') }}</span>
                        <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-amber-700 hover:text-amber-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                    </div>
                @endif

                @if(session('success'))
                    <div role="alert" data-flash-alert class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3">
                        <span class="font-medium">
                            {{ session('success') }}
                            <a href="{{ route('login') }}" class="underline font-semibold ml-1">Masuk di sini</a>
                        </span>
                        <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-emerald-700 hover:text-emerald-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.process') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                                Nama Lengkap
                            </label>
                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autocomplete="name"
                                placeholder="Nama lengkap Anda"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition-colors"
                            >
                        </div>

                        <div>
                            <label for="username" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                                Username
                            </label>
                            <input
                                id="username"
                                type="text"
                                name="username"
                                value="{{ old('username') }}"
                                required
                                autocomplete="username"
                                placeholder="Username unik"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition-colors"
                            >
                        </div>

                        <div>
                            <label for="email" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                                Email
                            </label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                                placeholder="email@contoh.com"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition-colors"
                            >
                        </div>

                        <div>
                            <label for="phone" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                                Nomor Telepon / WA
                            </label>
                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                required
                                autocomplete="tel"
                                placeholder="08xxxxxxxxxx"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition-colors"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Alamat Lengkap
                        </label>
                        <textarea
                            id="address"
                            name="address"
                            rows="2"
                            required
                            autocomplete="street-address"
                            placeholder="Alamat domisili lengkap"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition-colors"
                        >{{ old('address') }}</textarea>
                    </div>

                    <div data-password-group>
                        <label for="register-password" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input
                                id="register-password"
                                type="password"
                                name="password"
                                minlength="6"
                                required
                                autocomplete="new-password"
                                placeholder="Minimal 6 karakter"
                                class="w-full pl-3.5 pr-11 py-2.5 rounded-xl border border-stone-300 bg-white text-stone-900 text-sm placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 transition-colors"
                            >
                            <button
                                type="button"
                                data-toggle-password="register-password"
                                aria-pressed="false"
                                aria-label="Lihat kata sandi"
                                class="absolute inset-y-0 right-0 px-3 flex items-center text-stone-400 hover:text-stone-700 focus:outline-none focus:text-emerald-700 cursor-pointer"
                            >
                                <svg data-eye-open class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg data-eye-closed class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="w-full py-2.5 sm:py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold active:scale-[0.98] transition-all duration-200 shadow-sm cursor-pointer"
                    >
                        Daftar Akun
                    </button>
                </form>

                <p class="pt-4 border-t border-stone-100 text-center text-xs sm:text-sm text-stone-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-800 hover:underline">Masuk Sekarang</a>
                </p>
            </div>
        </div>
    </main>
@endsection
