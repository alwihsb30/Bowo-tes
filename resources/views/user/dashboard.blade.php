@extends('layouts.user', ['title' => 'Ringkasan — BOWO'])

@section('content')

    {{-- 1-Row Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-3 min-w-0">
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">Ringkasan</h1>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 border border-emerald-200/80 text-emerald-800 text-xs font-semibold truncate max-w-[200px] sm:max-w-xs">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0"></span>
                <span class="truncate">{{ $user->name }}</span>
            </span>
        </div>
        <a href="{{ route('user.setor') }}"
           class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm active:scale-[0.98] tactile-press transition-all duration-200 shadow-xs shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>+ Setor Sampah</span>
        </a>
    </div>

    {{-- FinTech Vault Card --}}
    <section class="bg-forest-dots rounded-2xl text-white p-5 sm:p-7 mb-6 border border-emerald-900/60 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
            <div class="min-w-0">
                <div class="flex items-center gap-2 text-xs font-semibold uppercase tracking-wider text-emerald-300/90">
                    <svg class="w-4 h-4 text-[#34D399] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span>Saldo Tabungan</span>
                </div>
                <div class="font-display tabular-nums text-3xl sm:text-4xl font-extrabold tracking-tight text-white mt-2 leading-none break-words">
                    Rp {{ number_format((float) $user->balance, 0, ',', '.') }}
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('user.setor') }}"
                   class="inline-flex items-center justify-center gap-2 bg-[#34D399] hover:bg-emerald-300 text-[#062C1E] font-semibold px-4 py-2.5 rounded-xl text-sm active:scale-[0.98] tactile-press transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>+ Setor Sampah</span>
                </a>
                <a href="{{ route('user.riwayat') }}"
                   class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-xl border border-emerald-700/80 bg-emerald-950/50 hover:bg-emerald-900/60 text-emerald-100 text-sm font-semibold tactile-press transition-colors">
                    Riwayat Saldo
                </a>
            </div>
        </div>

        {{-- Animated Monthly Target Progress Bar --}}
        <div class="mt-6 pt-5 border-t border-emerald-800/70">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                <div class="flex items-center gap-2 text-xs sm:text-sm font-semibold text-emerald-100">
                    <span>Target {{ $user->target?->period ?? 'Bulan Ini' }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="tabular-nums text-xs sm:text-sm font-medium text-emerald-200/90">
                        {{ number_format((float) $total_weight, 2, ',', '.') }} / {{ number_format((float) $target_weight, 0, ',', '.') }} kg
                    </span>
                    <span class="tabular-nums px-2 py-0.5 rounded-md bg-emerald-900/90 border border-emerald-700/60 text-[#34D399] text-xs font-bold">
                        {{ (int) $progress_pct }}%
                    </span>
                </div>
            </div>
            <div class="w-full h-3 rounded-full bg-emerald-950/90 border border-emerald-800/70 overflow-hidden" role="progressbar" aria-valuenow="{{ (int) $progress_pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres target setoran">
                <div id="vault-target-bar"
                     data-target-width="{{ max(0, min(100, (int) $progress_pct)) }}"
                     style="width: {{ max(0, min(100, (int) $progress_pct)) }}%;"
                     class="h-full rounded-full bg-[#34D399] transition-all duration-700 ease-out"></div>
            </div>
        </div>
    </section>

    {{-- 3 Compact Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-4 sm:p-5 flex items-center justify-between gap-3 card-lift">
            <div class="min-w-0">
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Poin</div>
                <div class="font-display tabular-nums text-2xl font-bold text-stone-900 mt-1 leading-tight">
                    {{ number_format((int) $user->points, 0, ',', '.') }}
                    <span class="text-sm font-semibold text-amber-600">Pts</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 border border-amber-200/70 text-[#F59E0B] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-4 sm:p-5 flex items-center justify-between gap-3 card-lift">
            <div class="min-w-0">
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Berat</div>
                <div class="font-display tabular-nums text-2xl font-bold text-stone-900 mt-1 leading-tight">
                    {{ number_format((float) $total_weight, 2, ',', '.') }}
                    <span class="text-sm font-semibold text-emerald-700">kg</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-200/70 text-emerald-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-4 sm:p-5 flex items-center justify-between gap-3 card-lift">
            <div class="min-w-0">
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Setoran</div>
                <div class="font-display tabular-nums text-2xl font-bold text-stone-900 mt-1 leading-tight">
                    {{ number_format((int) $total_deposits, 0, ',', '.') }}
                    <span class="text-sm font-semibold text-stone-500">transaksi</span>
                </div>
            </div>
            <div class="w-10 h-10 rounded-xl bg-stone-100 border border-stone-200 text-stone-700 flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Recent Deposits Hybrid Table-to-Card --}}
    <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between gap-3">
            <h2 class="font-display text-base sm:text-lg font-bold text-stone-900">Setoran Terbaru</h2>
            <a href="{{ route('user.setor') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:underline shrink-0">
                + Ajukan Baru
            </a>
        </div>

        @if($recent_deposits->isEmpty())
            <div class="p-8 sm:p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-stone-100 text-stone-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-stone-600">Belum ada setoran sampah tercatat.</p>
                <a href="{{ route('user.setor') }}"
                   class="mt-4 inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-semibold tactile-press transition-all duration-200">
                    + Setor Sampah Sekarang
                </a>
            </div>
        @else
            {{-- Desktop Table (md+) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-stone-50/80 border-b border-stone-200/80 text-xs uppercase tracking-wider text-stone-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Tanggal</th>
                            <th class="px-5 py-3 font-semibold">Jenis Sampah</th>
                            <th class="px-5 py-3 font-semibold text-right">Berat</th>
                            <th class="px-5 py-3 font-semibold text-right">Nilai</th>
                            <th class="px-5 py-3 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($recent_deposits as $dep)
                            @php
                                $depDate = '-';
                                if (!empty($dep->deposit_date)) {
                                    $depDate = is_string($dep->deposit_date)
                                        ? \Carbon\Carbon::parse($dep->deposit_date)->format('d M Y')
                                        : $dep->deposit_date->format('d M Y');
                                }
                            @endphp
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3.5 text-stone-500 whitespace-nowrap tabular-nums">{{ $depDate }}</td>
                                <td class="px-5 py-3.5 font-semibold text-stone-900">{{ $dep->wasteType->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-right text-stone-700 font-medium whitespace-nowrap tabular-nums">
                                    {{ number_format((float) $dep->weight, 2, ',', '.') }} kg
                                </td>
                                <td class="px-5 py-3.5 text-right font-bold text-stone-900 whitespace-nowrap tabular-nums">
                                    Rp {{ number_format((float) $dep->total_value, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    @if($dep->status === 'diverifikasi')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Diverifikasi
                                        </span>
                                    @elseif($dep->status === 'ditolak')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Compact Cards (<768px) --}}
            <div class="md:hidden divide-y divide-stone-100">
                @foreach($recent_deposits as $dep)
                    @php
                        $depDate = '-';
                        if (!empty($dep->deposit_date)) {
                            $depDate = is_string($dep->deposit_date)
                                ? \Carbon\Carbon::parse($dep->deposit_date)->format('d M Y')
                                : $dep->deposit_date->format('d M Y');
                        }
                    @endphp
                    <div class="p-4 space-y-2">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <div class="font-semibold text-sm text-stone-900 truncate">{{ $dep->wasteType->name ?? '-' }}</div>
                                <div class="text-xs text-stone-500 tabular-nums mt-0.5">{{ $depDate }}</div>
                            </div>
                            @if($dep->status === 'diverifikasi')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                    Diverifikasi
                                </span>
                            @elseif($dep->status === 'ditolak')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200 shrink-0">
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                                    Menunggu
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between pt-1 text-xs">
                            <span class="tabular-nums font-medium text-stone-600">{{ number_format((float) $dep->weight, 2, ',', '.') }} kg</span>
                            <span class="tabular-nums font-bold text-stone-900 text-sm">Rp {{ number_format((float) $dep->total_value, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const bar = document.getElementById('vault-target-bar');
    if (!bar) return;

    const targetWidth = Math.max(0, Math.min(100, parseInt(bar.dataset.targetWidth || '0', 10)));
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || targetWidth === 0) {
        bar.style.width = targetWidth + '%';
        return;
    }

    bar.style.width = '0%';
    window.requestAnimationFrame(function () {
        window.requestAnimationFrame(function () {
            bar.style.width = targetWidth + '%';
        });
    });
});
</script>
@endpush
