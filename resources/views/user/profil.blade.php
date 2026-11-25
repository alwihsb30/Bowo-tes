@extends('layouts.user', ['title' => 'Profil Saya — BOWO'])

@section('content')

    {{-- ===== HERO HEADER PROFIL ===== --}}
    <div class="relative bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-500 rounded-2xl sm:rounded-3xl p-5 sm:p-7 mb-6 sm:mb-8 overflow-hidden shadow-lg shadow-emerald-200" data-aos="fade-down">
        {{-- Dekorasi background --}}
        <div class="absolute -top-10 -right-10 w-44 h-44 bg-white/10 rounded-full blur-xl pointer-events-none animate-float-subtle"></div>
        <div class="absolute -bottom-10 -left-6 w-52 h-52 bg-white/5 rounded-full blur-lg pointer-events-none animate-float-delayed"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-center justify-between gap-5">
            <div class="flex items-center gap-4 sm:gap-5">
                {{-- Foto Avatar Header --}}
                <div class="relative shrink-0">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full overflow-hidden ring-4 ring-white/30 shadow-lg bg-emerald-800 flex items-center justify-center">
                        @if($user->avatar_url)
                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-2xl sm:text-3xl font-black text-white select-none">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                        @endif
                    </div>
                    <span class="absolute bottom-0 right-0 w-5 h-5 bg-emerald-400 border-2 border-emerald-800 rounded-full flex items-center justify-center" title="Akun Aktif">
                        <span class="w-1.5 h-1.5 bg-white rounded-full"></span>
                    </span>
                </div>

                {{-- Detail Nama & Status --}}
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <h1 class="text-xl sm:text-2xl font-black text-white truncate">{{ $user->name }}</h1>
                        <span class="inline-flex items-center gap-1 bg-white/20 text-white text-xs font-bold px-2.5 py-0.5 rounded-full shrink-0">
                            <svg class="w-3 h-3 text-emerald-200" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Nasabah Aktif
                        </span>
                    </div>
                    <p class="text-emerald-100 text-xs sm:text-sm flex flex-wrap items-center gap-x-2 gap-y-0.5">
                        <span>{{ '@' . $user->username }}</span>
                        <span class="text-emerald-300 hidden sm:inline">•</span>
                        <span class="truncate max-w-[180px] sm:max-w-none">{{ $user->email }}</span>
                    </p>
                    <p class="text-emerald-200/80 text-[11px] sm:text-xs mt-1">
                        Terdaftar sejak {{ $user->created_at ? \Carbon\Carbon::parse($user->created_at)->translatedFormat('d F Y') : '-' }}
                    </p>
                </div>
            </div>

            {{-- Tombol Aksi Cepat ke Setoran --}}
            <div class="flex items-center gap-2.5 self-start sm:self-center shrink-0">
                <a href="{{ route('user.setor') }}" class="inline-flex items-center gap-1.5 bg-white text-emerald-700 hover:bg-emerald-50 px-4 py-2 rounded-xl font-bold text-xs sm:text-sm shadow-md transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Setor Sampah
                </a>
            </div>
        </div>
    </div>

    {{-- ===== 3 KARTU STATISTIK MINI ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-5 mb-6 sm:mb-8">
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md hover:border-emerald-100 transition-all" data-aos="zoom-in" data-aos-delay="50">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-slate-500 text-xs font-medium">Saldo Dompet</div>
                <div class="text-lg sm:text-xl font-black text-emerald-600 mt-0.5 truncate">Rp {{ number_format($user->balance, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md hover:border-amber-100 transition-all" data-aos="zoom-in" data-aos-delay="100">
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-slate-500 text-xs font-medium">Poin Kontribusi</div>
                <div class="text-lg sm:text-xl font-black text-amber-500 mt-0.5 truncate" data-count-to="{{ $user->points }}">{{ number_format($user->points) }}</div>
            </div>
        </div>

        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 hover:shadow-md hover:border-teal-100 transition-all" data-aos="zoom-in" data-aos-delay="150">
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
            </div>
            <div class="min-w-0">
                <div class="text-slate-500 text-xs font-medium">Total Didaur Ulang</div>
                <div class="text-lg sm:text-xl font-black text-teal-600 mt-0.5 truncate">{{ number_format($total_weight, 1) }} <span class="text-xs font-bold">kg</span></div>
            </div>
        </div>
    </div>

    {{-- ===== KONTEN UTAMA: 2 KOLOM ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8">

        {{-- ===== KOLOM KIRI: Kartu Ringkasan Akun (4/12) ===== --}}
        <div class="lg:col-span-4 space-y-6" data-aos="fade-up" data-aos-delay="100">
            
            {{-- Kartu Ringkasan Akun & Avatar --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5 sm:p-6 text-center">
                <div class="relative inline-block mx-auto mb-3">
                    <div class="w-24 h-24 rounded-full overflow-hidden ring-4 ring-emerald-100 shadow-md bg-emerald-50 flex items-center justify-center mx-auto">
                        @if($user->avatar_url)
                            <img id="sidebar-preview-img" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                        @else
                            <div id="sidebar-initial-box" class="w-full h-full flex items-center justify-center bg-emerald-600 text-white text-3xl font-black">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <img id="sidebar-preview-img" src="" alt="Preview" class="w-full h-full object-cover hidden">
                        @endif
                    </div>
                </div>

                <h3 class="font-extrabold text-slate-800 text-base sm:text-lg">{{ $user->name }}</h3>
                <p class="text-slate-400 text-xs mt-0.5">{{ '@' . $user->username }}</p>

                <div class="mt-4 pt-4 border-t border-slate-100 text-left space-y-3">
                    <div class="flex items-center justify-between text-xs py-1">
                        <span class="text-slate-400 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            Email
                        </span>
                        <span class="font-semibold text-slate-700 truncate max-w-[160px]" title="{{ $user->email }}">{{ $user->email }}</span>
                    </div>

                    <div class="flex items-center justify-between text-xs py-1">
                        <span class="text-slate-400 flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            Telepon
                        </span>
                        <span class="font-semibold text-slate-700">{{ $user->phone }}</span>
                    </div>

                    <div class="flex items-start justify-between text-xs py-1 gap-2">
                        <span class="text-slate-400 flex items-center gap-1.5 shrink-0">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Alamat
                        </span>
                        <span class="font-semibold text-slate-700 text-right leading-tight">{{ $user->address }}</span>
                    </div>
                </div>

                {{-- Ringkasan Setoran --}}
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <div class="text-xs font-bold text-slate-500 mb-3 text-left">Aktivitas Bank Sampah</div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="bg-slate-50 rounded-xl p-3 text-center border border-slate-100">
                            <div class="text-xl font-black text-slate-800">{{ $total_deposits }}</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Total Pengajuan</div>
                        </div>
                        <div class="bg-emerald-50/60 rounded-xl p-3 text-center border border-emerald-100">
                            <div class="text-xl font-black text-emerald-600">{{ $verified_count }}</div>
                            <div class="text-[11px] text-emerald-700 mt-0.5">Terverifikasi</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tips Keamanan / Informasi --}}
            <div class="bg-emerald-50/70 border border-emerald-200/70 rounded-2xl p-4 sm:p-5 text-xs text-emerald-900">
                <div class="flex items-center gap-2 font-bold text-emerald-800 mb-1.5">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Informasi Data Akun
                </div>
                <p class="text-emerald-800/80 leading-relaxed">
                    Pastikan nomor telepon/WhatsApp selalu aktif untuk menerima konfirmasi verifikasi setoran dan notifikasi penarikan saldo dari pengelola BOWO.
                </p>
            </div>

        </div>

        {{-- ===== KOLOM KANAN: Form Pengaturan Profil (8/12) ===== --}}
        <div class="lg:col-span-8" data-aos="fade-up" data-aos-delay="150">
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                
                {{-- Header Form --}}
                <div class="px-5 sm:px-7 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800 text-base sm:text-lg">Edit Profil & Foto</h2>
                            <p class="text-slate-400 text-xs">Perbarui foto dan informasi akun Anda</p>
                        </div>
                    </div>
                </div>

                {{-- Form Utama --}}
                <form method="POST" action="{{ route('user.profil.update') }}" enctype="multipart/form-data" class="p-5 sm:p-7 space-y-7">
                    @csrf
                    @method('PUT')

                    {{-- 1. BAGIAN GANTI FOTO PROFIL --}}
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Foto Profil</label>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center gap-5 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                            {{-- Preview Gambar --}}
                            <div class="relative shrink-0 w-20 h-20 rounded-full overflow-hidden bg-white shadow-sm ring-2 ring-emerald-500/30 flex items-center justify-center">
                                @if($user->avatar_url)
                                    <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="Preview Foto" class="w-full h-full object-cover">
                                @else
                                    <div id="initial-placeholder" class="w-full h-full flex items-center justify-center bg-emerald-600 text-white text-2xl font-black">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <img id="avatar-preview" src="" alt="Preview Foto" class="w-full h-full object-cover hidden">
                                @endif
                            </div>

                            {{-- Input & Tombol Upload --}}
                            <div class="flex-1 space-y-2">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <label for="avatar" class="cursor-pointer inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs sm:text-sm transition shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        Pilih Foto Baru
                                    </label>
                                    <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" class="hidden" onchange="previewAvatar(event)">

                                    @if($user->avatar)
                                        <button type="button" onclick="toggleRemoveAvatar()" id="btn-remove-avatar" class="inline-flex items-center gap-1.5 bg-white border border-red-200 text-red-600 hover:bg-red-50 font-semibold px-3 py-2 rounded-xl text-xs transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            <span id="remove-text">Hapus Foto</span>
                                        </button>
                                        <input type="checkbox" name="remove_avatar" value="1" id="remove_avatar_checkbox" class="hidden">
                                    @endif
                                </div>
                                <p id="file-name-info" class="text-xs text-slate-400">
                                    Format: JPG, JPEG, PNG, WEBP, atau GIF. Maksimal 2MB.
                                </p>
                            </div>
                        </div>
                    </div>

                    {{-- 2. BAGIAN INFORMASI PRIBADI --}}
                    <div>
                        <div class="flex items-center gap-2 pb-2 mb-4 border-b border-slate-100">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <h3 class="font-bold text-slate-700 text-xs sm:text-sm uppercase tracking-wider">Informasi Pribadi</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 text-xs sm:text-sm">
                            {{-- Nama Lengkap --}}
                            <div>
                                <label for="name" class="block font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition text-slate-800 font-medium">
                            </div>

                            {{-- Username (Readonly) --}}
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <label class="block font-semibold text-slate-700">Username</label>
                                    <span class="text-[11px] text-slate-400 flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        Tidak dapat diubah
                                    </span>
                                </div>
                                <input type="text" value="{{ $user->username }}" disabled
                                       class="w-full px-3.5 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-400 text-sm cursor-not-allowed font-mono">
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="block font-semibold text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition text-slate-800 font-medium">
                            </div>

                            {{-- Nomor Telepon --}}
                            <div>
                                <label for="phone" class="block font-semibold text-slate-700 mb-1.5">Nomor Telepon / WhatsApp <span class="text-red-500">*</span></label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition text-slate-800 font-medium">
                            </div>

                            {{-- Alamat Lengkap --}}
                            <div class="sm:col-span-2">
                                <label for="address" class="block font-semibold text-slate-700 mb-1.5">Alamat Lengkap <span class="text-red-500">*</span></label>
                                <textarea id="address" name="address" rows="3" required
                                          class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition text-slate-800 font-medium leading-relaxed">{{ old('address', $user->address) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- 3. BAGIAN KEAMANAN / KATA SANDI --}}
                    <div>
                        <div class="flex items-center gap-2 pb-2 mb-4 border-b border-slate-100">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <h3 class="font-bold text-slate-700 text-xs sm:text-sm uppercase tracking-wider">
                                Ubah Kata Sandi <span class="normal-case font-normal text-slate-400 text-xs">(kosongkan jika tidak ingin mengubah)</span>
                            </h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 text-xs sm:text-sm">
                            <div>
                                <label for="password" class="block font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                                <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition text-slate-800">
                            </div>

                            <div>
                                <label for="password_confirmation" class="block font-semibold text-slate-700 mb-1.5">Ulangi Kata Sandi Baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Konfirmasi kata sandi baru"
                                       class="w-full px-3.5 py-2.5 bg-white border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition text-slate-800">
                            </div>
                        </div>
                    </div>

                    {{-- TOMBOL SUBMIT --}}
                    <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <span class="text-xs text-slate-400 order-2 sm:order-1">
                            Perubahan akan langsung diperbarui di akun Anda.
                        </span>
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold px-6 py-2.5 rounded-xl transition shadow-md shadow-emerald-600/20 text-sm order-1 sm:order-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection

@push('scripts')
<script>
    // Live preview untuk foto profil yang dipilih
    function previewAvatar(event) {
        const file = event.target.files[0];
        if (!file) return;

        // Validasi ukuran client-side (maks 2MB)
        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran file foto melebihi batas maksimal 2MB.');
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            const placeholder = document.getElementById('initial-placeholder');
            const sidePreview = document.getElementById('sidebar-preview-img');
            const sideInitial = document.getElementById('sidebar-initial-box');
            const fileNameInfo = document.getElementById('file-name-info');

            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
            }
            if (placeholder) {
                placeholder.classList.add('hidden');
            }

            if (sidePreview) {
                sidePreview.src = e.target.result;
                sidePreview.classList.remove('hidden');
            }
            if (sideInitial) {
                sideInitial.classList.add('hidden');
            }

            if (fileNameInfo) {
                fileNameInfo.innerHTML = '<span class="text-emerald-600 font-semibold">✓ ' + file.name + '</span> (' + (file.size / 1024).toFixed(1) + ' KB) terpilih.';
            }

            // Batalkan status hapus jika sebelumnya ditandai hapus
            const removeCheckbox = document.getElementById('remove_avatar_checkbox');
            if (removeCheckbox) {
                removeCheckbox.checked = false;
                const removeText = document.getElementById('remove-text');
                if (removeText) removeText.textContent = 'Hapus Foto';
            }
        };
        reader.readAsDataURL(file);
    }

    // Toggle hapus foto
    function toggleRemoveAvatar() {
        const checkbox = document.getElementById('remove_avatar_checkbox');
        const removeText = document.getElementById('remove-text');
        const preview = document.getElementById('avatar-preview');
        const placeholder = document.getElementById('initial-placeholder');
        const fileNameInfo = document.getElementById('file-name-info');
        const fileInput = document.getElementById('avatar');

        if (!checkbox) return;

        checkbox.checked = !checkbox.checked;

        if (checkbox.checked) {
            // Reset input file
            if (fileInput) fileInput.value = '';
            if (removeText) removeText.textContent = 'Batal Hapus';
            if (preview) preview.classList.add('opacity-30', 'grayscale');
            if (fileNameInfo) fileNameInfo.innerHTML = '<span class="text-red-500 font-medium">Foto profil akan dihapus saat tombol Simpan ditekan.</span>';
        } else {
            if (removeText) removeText.textContent = 'Hapus Foto';
            if (preview) preview.classList.remove('opacity-30', 'grayscale');
            if (fileNameInfo) fileNameInfo.textContent = 'Format: JPG, JPEG, PNG, WEBP, atau GIF. Maksimal 2MB.';
        }
    }
</script>
@endpush
