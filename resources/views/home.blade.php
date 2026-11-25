@extends('layouts.app', ['title' => 'BOWO — Bank of Waste Online'])

@section('body')
    @include('partials.public-nav')

    {{-- Global Flash Notifications --}}
    @if(session('error') || session('warning') || session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 space-y-2.5">
            @if(session('success'))
                <div role="alert" data-flash-alert class="bg-emerald-50 border border-emerald-300 text-emerald-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3 shadow-xs">
                    <span class="font-medium">{{ session('success') }}</span>
                    <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-emerald-700 hover:text-emerald-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                </div>
            @endif
            @if(session('warning'))
                <div role="alert" data-flash-alert class="bg-amber-50 border border-amber-300 text-amber-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3 shadow-xs">
                    <span class="font-medium">{{ session('warning') }}</span>
                    <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-amber-700 hover:text-amber-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                </div>
            @endif
            @if(session('error'))
                <div role="alert" data-flash-alert class="bg-rose-50 border border-rose-300 text-rose-900 px-4 py-3 rounded-xl text-xs sm:text-sm flex items-center justify-between gap-3 shadow-xs">
                    <span class="font-medium">{{ session('error') }}</span>
                    <button type="button" data-flash-dismiss aria-label="Tutup notifikasi" class="text-rose-700 hover:text-rose-950 font-bold text-lg leading-none px-1 cursor-pointer">&times;</button>
                </div>
            @endif
        </div>
    @endif

    <main>
        {{-- 2-Column Hero Section --}}
        <section class="bg-[#F5F4EE] py-10 sm:py-14 lg:py-20">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                {{-- Left Column: Headline, CTA, 3-Stat Strip --}}
                <div class="lg:col-span-7 space-y-6 min-w-0">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white border border-stone-200/90 shadow-[0_1px_2px_rgba(0,0,0,0.03)] text-xs font-semibold text-stone-700">
                        <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                        <span>Bank Sampah Digital</span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight text-stone-900 leading-[1.08]">
                        Tukar Sampah Terpilah<br>
                        <span class="text-emerald-700">Jadi Saldo Rupiah.</span>
                    </h1>

                    <p class="text-stone-600 text-sm sm:text-base lg:text-lg max-w-xl leading-relaxed">
                        Catat setoran dari rumah, timbang di titik BOWO, dan pantau saldo tabungan beserta poin kontribusi dalam satu catatan transparan.
                    </p>

                    <div class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
                        @if(auth()->check())
                            @php
                                $primaryRoute = auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.setor');
                                $primaryLabel = auth()->user()->role === 'admin' ? 'Buka Dashboard Admin' : 'Setor Sampah Sekarang';
                            @endphp
                            <a href="{{ $primaryRoute }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press shadow-sm">
                                <span>{{ $primaryLabel }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press shadow-sm">
                                <span>Daftar &amp; Mulai Setor</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        @endif

                        <a href="#harga-sampah" class="inline-flex items-center justify-center gap-2 px-5 py-3.5 rounded-xl border border-stone-300 bg-white hover:bg-stone-100 text-stone-800 text-sm font-semibold tactile-press">
                            <span>Lihat Harga Sampah</span>
                        </a>
                    </div>

                    {{-- 3-Stat Strip --}}
                    <div class="grid grid-cols-3 gap-3 sm:gap-5 pt-6 border-t border-stone-200/90">
                        <div class="min-w-0">
                            <div class="font-display text-xl sm:text-2xl lg:text-3xl font-extrabold text-stone-900 tabular-nums">
                                {{ number_format($total_users, 0, ',', '.') }}
                            </div>
                            <div class="text-[11px] sm:text-xs font-medium text-stone-500 mt-0.5">Nasabah Aktif</div>
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-xl sm:text-2xl lg:text-3xl font-extrabold text-emerald-700 tabular-nums">
                                {{ number_format((float) $total_waste, 1, ',', '.') }} <span class="text-sm sm:text-base font-bold text-stone-600">kg</span>
                            </div>
                            <div class="text-[11px] sm:text-xs font-medium text-stone-500 mt-0.5">Sampah Terkumpul</div>
                        </div>
                        <div class="min-w-0">
                            <div class="font-display text-xl sm:text-2xl lg:text-3xl font-extrabold text-stone-900 tabular-nums">
                                {{ number_format($total_deposits, 0, ',', '.') }}
                            </div>
                            <div class="text-[11px] sm:text-xs font-medium text-stone-500 mt-0.5">Setoran Terverifikasi</div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Hero Simulator #062C1E Dark Card --}}
                <div class="lg:col-span-5 min-w-0">
                    <div class="bg-forest-dots rounded-2xl p-5 sm:p-7 text-white shadow-xl border border-emerald-900/60">
                        <div class="flex items-center justify-between gap-3 pb-4 border-b border-emerald-900/70">
                            <div>
                                <span class="text-[11px] font-semibold uppercase tracking-wider text-[#34D399] block">Kalkulator Setoran</span>
                                <h2 class="font-display text-lg sm:text-xl font-bold text-white mt-0.5">Simulasi Nilai Sampah</h2>
                            </div>
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-emerald-950/90 border border-emerald-800/80 text-[11px] font-semibold text-[#34D399] shrink-0">
                                Tarif Aktif
                            </span>
                        </div>

                        @if($waste_types->isEmpty())
                            <div class="py-10 text-center space-y-2">
                                <p class="text-sm font-medium text-emerald-100">Belum ada jenis sampah aktif.</p>
                                <p class="text-xs text-emerald-200/70">Tarif komoditas akan tampil di sini setelah diaktifkan admin.</p>
                            </div>
                        @else
                            <div class="mt-5 space-y-4">
                                {{-- Waste Type Select --}}
                                <div>
                                    <label for="sim-waste-type" class="block text-xs font-semibold text-emerald-100/90 mb-1.5">
                                        Jenis Sampah
                                    </label>
                                    <select
                                        id="sim-waste-type"
                                        class="w-full px-3.5 py-2.5 rounded-xl bg-emerald-950/90 border border-emerald-800/80 text-white text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#34D399] focus:border-[#34D399] tabular-nums"
                                    >
                                        @foreach($waste_types as $type)
                                            <option
                                                value="{{ $type->id }}"
                                                data-price="{{ (float) $type->price_per_kg }}"
                                                data-name="{{ $type->name }}"
                                            >
                                                {{ $type->name }} — Rp {{ number_format($type->price_per_kg, 0, ',', '.') }}/kg
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Quick-Tap Weight Chips & Numeric Weight Input --}}
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-1.5">
                                        <label for="sim-weight" class="block text-xs font-semibold text-emerald-100/90">
                                            Perkiraan Berat
                                        </label>
                                        <span id="sim-rate-label" class="text-[11px] font-medium text-emerald-200/80 tabular-nums">
                                            Rp {{ number_format($waste_types->first()->price_per_kg, 0, ',', '.') }} / kg
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-4 gap-2 mb-2.5" role="group" aria-label="Pilihan cepat berat sampah">
                                        @foreach(['1' => '1 kg', '2.5' => '2.5 kg', '5' => '5 kg', '10' => '10 kg'] as $chipVal => $chipLabel)
                                            <button
                                                type="button"
                                                data-weight-chip="{{ $chipVal }}"
                                                class="py-2 px-2 rounded-xl border text-xs font-semibold tabular-nums transition-all duration-150 active:scale-[0.98] cursor-pointer {{ $chipVal === '2.5' ? 'bg-[#34D399] text-[#062C1E] border-[#34D399]' : 'bg-emerald-950/70 text-emerald-100 border-emerald-800/80 hover:border-[#34D399]/60' }}"
                                            >
                                                {{ $chipLabel }}
                                            </button>
                                        @endforeach
                                    </div>

                                    <div class="relative">
                                        <input
                                            id="sim-weight"
                                            type="number"
                                            step="0.1"
                                            min="0.1"
                                            value="2.5"
                                            inputmode="decimal"
                                            class="w-full pl-3.5 pr-12 py-2.5 rounded-xl bg-emerald-950/90 border border-emerald-800/80 text-white text-sm font-semibold tabular-nums focus:outline-none focus:ring-2 focus:ring-[#34D399] focus:border-[#34D399]"
                                        >
                                        <span class="absolute inset-y-0 right-3.5 flex items-center text-xs font-semibold text-emerald-200/80 pointer-events-none">kg</span>
                                    </div>
                                </div>

                                {{-- Live Output Panel --}}
                                <div
                                    id="sim-output-panel"
                                    class="estimate-pulse rounded-xl bg-emerald-950/90 border border-emerald-800/90 p-4 space-y-3"
                                >
                                    <div class="flex items-baseline justify-between gap-3">
                                        <span class="text-xs font-medium text-emerald-100/80">Estimasi Saldo</span>
                                        <span id="sim-rp-output" class="font-display text-2xl sm:text-3xl font-extrabold text-[#34D399] tabular-nums">
                                            Rp {{ number_format(round((float) $waste_types->first()->price_per_kg * 2.5), 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="pt-2.5 border-t border-emerald-900/80 flex items-center justify-between gap-3">
                                        <span class="text-xs font-medium text-emerald-100/80">Estimasi Poin</span>
                                        <span id="sim-pts-output" class="font-display text-lg sm:text-xl font-bold text-[#F59E0B] tabular-nums">
                                            25 Pts
                                        </span>
                                    </div>
                                </div>

                                <a
                                    href="{{ auth()->check() ? (auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.setor')) : route('register') }}"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-[#34D399] hover:bg-emerald-300 text-[#062C1E] text-sm font-bold tactile-press transition-colors"
                                >
                                    <span>{{ auth()->check() && auth()->user()->role !== 'admin' ? 'Ajukan Setoran Ini' : 'Setor Lewat Akun Nasabah' }}</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        {{-- Dark-Contrast 4-Step Process Strip (01-04) --}}
        <section class="bg-stone-950 text-white py-12 sm:py-16 border-y border-stone-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 mb-8 sm:mb-10">
                    <h2 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-white">Alur Setor BOWO</h2>
                    <a href="{{ route('leaderboard') }}" class="text-xs sm:text-sm font-semibold text-[#34D399] hover:text-emerald-300 transition-colors">
                        Lihat Peringkat Nasabah &rarr;
                    </a>
                </div>

                @php
                    $steps = [
                        ['no' => '01', 'title' => 'Pilah', 'desc' => 'Pisahkan plastik, kardus, kertas, dan logam dalam kondisi bersih.'],
                        ['no' => '02', 'title' => 'Setor', 'desc' => 'Kirim pengajuan setoran lewat akun nasabah sesuai estimasi berat.'],
                        ['no' => '03', 'title' => 'Verifikasi', 'desc' => 'Timbang di lokasi BOWO agar admin mengonfirmasi berat aktual.'],
                        ['no' => '04', 'title' => 'Cairkan / Kumpulkan Poin', 'desc' => 'Saldo rupiah dan poin kontribusi langsung tercatat di rekening Anda.'],
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                    @foreach($steps as $step)
                        <div class="rounded-2xl bg-stone-900/90 border border-stone-800 p-5 flex flex-col justify-between gap-3">
                            <span class="font-display text-2xl font-extrabold text-[#34D399] tabular-nums">{{ $step['no'] }}</span>
                            <div>
                                <h3 class="font-display text-lg font-bold text-white">{{ $step['title'] }}</h3>
                                <p class="text-xs sm:text-sm text-stone-400 mt-1.5 leading-relaxed">{{ $step['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Waste Commodity Price Board (#harga-sampah) --}}
        <section id="harga-sampah" class="py-12 sm:py-16 lg:py-20 bg-[#F5F4EE]">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
                    <div>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">Daftar Harga Sampah</h2>
                        <p class="text-sm text-stone-500 mt-1">Tarif resmi per kilogram berdasarkan kategori terpilah.</p>
                    </div>

                    @if($waste_types->isNotEmpty())
                        @php
                            $categories = $waste_types->pluck('category')->filter()->unique()->values();
                        @endphp
                        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori sampah">
                            <button
                                type="button"
                                data-category-filter="all"
                                class="px-3.5 py-1.5 rounded-full border text-xs font-semibold transition-all duration-200 active:scale-[0.98] cursor-pointer bg-stone-900 text-white border-stone-900"
                            >
                                Semua
                            </button>
                            @foreach($categories as $category)
                                <button
                                    type="button"
                                    data-category-filter="{{ strtolower($category) }}"
                                    class="px-3.5 py-1.5 rounded-full border text-xs font-semibold transition-all duration-200 active:scale-[0.98] cursor-pointer bg-white text-stone-700 border-stone-200/90 hover:border-emerald-300"
                                >
                                    {{ $category }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if($waste_types->isEmpty())
                    <div class="bg-white border border-stone-200/90 rounded-2xl p-8 text-center shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                        <p class="font-display font-bold text-stone-800 text-base">Daftar harga sampah belum tersedia</p>
                        <p class="text-xs sm:text-sm text-stone-500 mt-1">Silakan cek kembali setelah admin menambahkan kategori aktif.</p>
                    </div>
                @else
                    <div id="commodity-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                        @foreach($waste_types as $type)
                            @php
                                $catKey = strtolower(trim($type->category ?? ''));
                            @endphp
                            <article
                                data-commodity-card
                                data-category="{{ $catKey }}"
                                class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] hover:border-emerald-300 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between gap-4"
                            >
                                <div>
                                    <div class="flex items-center justify-between gap-2 mb-3.5">
                                        <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 text-emerald-700 flex items-center justify-center shrink-0">
                                            @if(str_contains($catKey, 'plastik'))
                                                {{-- Plastik SVG --}}
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 3h4v2.5l2 2V20a1 1 0 01-1 1H9a1 1 0 01-1-1V7.5l2-2V3z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12h8"/>
                                                </svg>
                                            @elseif(str_contains($catKey, 'kardus'))
                                                {{-- Kardus SVG --}}
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                </svg>
                                            @elseif(str_contains($catKey, 'kertas'))
                                                {{-- Kertas SVG --}}
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            @elseif(str_contains($catKey, 'logam'))
                                                {{-- Logam SVG --}}
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3l7 4v10l-7 4-7-4V7l7-4z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 12l7-5m-7 5v9m0-9L5 7"/>
                                                </svg>
                                            @else
                                                {{-- Fallback Komoditas SVG --}}
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <span class="px-2.5 py-1 rounded-full bg-stone-100 border border-stone-200/80 text-[11px] font-semibold uppercase tracking-wide text-stone-700">
                                            {{ $type->category }}
                                        </span>
                                    </div>

                                    <h3 class="font-display text-base sm:text-lg font-bold text-stone-900 leading-snug">
                                        {{ $type->name }}
                                    </h3>
                                    <p class="text-xs text-stone-500 mt-1.5 leading-relaxed">
                                        {{ $type->description ?? 'Sampah anorganik terpilah siap setor.' }}
                                    </p>
                                </div>

                                <div class="pt-3.5 border-t border-stone-100 flex items-baseline justify-between gap-2">
                                    <span class="text-xs font-medium text-stone-500">Harga beli</span>
                                    <span class="font-display text-base sm:text-lg font-extrabold text-emerald-700 tabular-nums">
                                        Rp {{ number_format($type->price_per_kg, 0, ',', '.') }} <span class="text-xs font-semibold text-stone-500">/ kg</span>
                                    </span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>

    @include('partials.public-footer')

    @push('scripts')
    <script>
        (function () {
            'use strict';

            // 1. Hero Simulator with 220ms rAF Number Tween
            const selectEl = document.getElementById('sim-waste-type');
            const weightInput = document.getElementById('sim-weight');
            const rpOutput = document.getElementById('sim-rp-output');
            const ptsOutput = document.getElementById('sim-pts-output');
            const rateLabel = document.getElementById('sim-rate-label');
            const outputPanel = document.getElementById('sim-output-panel');
            const chipButtons = document.querySelectorAll('[data-weight-chip]');

            if (selectEl && weightInput && rpOutput && ptsOutput) {
                const nf = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
                const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                let currentRp = 0;
                let currentPts = 0;
                let rafId = null;
                let pulseTimer = null;

                function getPrice() {
                    const opt = selectEl.options[selectEl.selectedIndex];
                    return opt ? (parseFloat(opt.getAttribute('data-price')) || 0) : 0;
                }

                function getWeight() {
                    const parsed = parseFloat(weightInput.value);
                    return Number.isFinite(parsed) && parsed > 0 ? parsed : 0;
                }

                function syncChips(activeWeight) {
                    chipButtons.forEach(function (btn) {
                        const chipVal = parseFloat(btn.getAttribute('data-weight-chip'));
                        const isMatch = Math.abs(chipVal - activeWeight) < 0.001;
                        btn.classList.toggle('bg-[#34D399]', isMatch);
                        btn.classList.toggle('text-[#062C1E]', isMatch);
                        btn.classList.toggle('border-[#34D399]', isMatch);
                        btn.classList.toggle('bg-emerald-950/70', !isMatch);
                        btn.classList.toggle('text-emerald-100', !isMatch);
                        btn.classList.toggle('border-emerald-800/80', !isMatch);
                    });
                }

                function triggerPulse() {
                    if (!outputPanel || prefersReducedMotion) return;
                    outputPanel.classList.add('ring-2', 'ring-[#34D399]/60', 'border-[#34D399]/60');
                    if (pulseTimer) window.clearTimeout(pulseTimer);
                    pulseTimer = window.setTimeout(function () {
                        outputPanel.classList.remove('ring-2', 'ring-[#34D399]/60', 'border-[#34D399]/60');
                    }, 220);
                }

                function renderValues(rpVal, ptsVal) {
                    rpOutput.textContent = 'Rp ' + nf.format(Math.round(rpVal));
                    ptsOutput.textContent = nf.format(Math.round(ptsVal)) + ' Pts';
                }

                function updateSimulator(animate) {
                    const price = getPrice();
                    const weight = getWeight();
                    const targetRp = Math.round(price * weight);
                    const targetPts = weight > 0 ? Math.ceil(weight * 10) : 0;

                    if (rateLabel) {
                        rateLabel.textContent = 'Rp ' + nf.format(Math.round(price)) + ' / kg';
                    }
                    syncChips(weight);

                    if (rafId) {
                        window.cancelAnimationFrame(rafId);
                        rafId = null;
                    }

                    if (!animate || prefersReducedMotion) {
                        currentRp = targetRp;
                        currentPts = targetPts;
                        renderValues(targetRp, targetPts);
                        return;
                    }

                    triggerPulse();
                    const startRp = currentRp;
                    const startPts = currentPts;
                    const duration = 220;
                    const startTime = performance.now();

                    function tick(now) {
                        const elapsed = now - startTime;
                        const progress = Math.min(1, elapsed / duration);
                        const eased = 1 - Math.pow(1 - progress, 3);

                        currentRp = startRp + (targetRp - startRp) * eased;
                        currentPts = startPts + (targetPts - startPts) * eased;
                        renderValues(currentRp, currentPts);

                        if (progress < 1) {
                            rafId = window.requestAnimationFrame(tick);
                        } else {
                            currentRp = targetRp;
                            currentPts = targetPts;
                            renderValues(targetRp, targetPts);
                            rafId = null;
                        }
                    }

                    rafId = window.requestAnimationFrame(tick);
                }

                // Initialize baseline values immediately without animation
                updateSimulator(false);

                selectEl.addEventListener('change', function () {
                    updateSimulator(true);
                });

                weightInput.addEventListener('input', function () {
                    updateSimulator(true);
                });

                chipButtons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        weightInput.value = btn.getAttribute('data-weight-chip');
                        updateSimulator(true);
                    });
                });
            }

            // 2. Category Pill Filter on Commodity Price Board
            const filterButtons = document.querySelectorAll('[data-category-filter]');
            const commodityCards = document.querySelectorAll('[data-commodity-card]');

            if (filterButtons.length && commodityCards.length) {
                filterButtons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const selected = btn.getAttribute('data-category-filter');

                        filterButtons.forEach(function (pill) {
                            const isActive = pill === btn;
                            pill.classList.toggle('bg-stone-900', isActive);
                            pill.classList.toggle('text-white', isActive);
                            pill.classList.toggle('border-stone-900', isActive);
                            pill.classList.toggle('bg-white', !isActive);
                            pill.classList.toggle('text-stone-700', !isActive);
                            pill.classList.toggle('border-stone-200/90', !isActive);
                        });

                        commodityCards.forEach(function (card) {
                            const cardCat = card.getAttribute('data-category');
                            const match = selected === 'all' || cardCat === selected;
                            card.classList.toggle('hidden', !match);
                        });
                    });
                });
            }
        })();
    </script>
    @endpush
@endsection
