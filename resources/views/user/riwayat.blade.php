@extends('layouts.user', ['title' => 'Riwayat & Saldo — BOWO'])

@section('content')

    {{-- Concise 1-Row Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">Riwayat &amp; Mutasi</h1>
        <a href="{{ route('user.setor') }}"
           class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl font-semibold text-sm active:scale-[0.98] tactile-press transition-all duration-200 shadow-xs self-start sm:self-auto">
            + Setor Sampah
        </a>
    </div>

    {{-- 2 tabular-nums Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-forest-dots rounded-2xl p-5 sm:p-6 text-white border border-emerald-900/60 shadow-sm flex items-center justify-between gap-4">
            <div class="min-w-0">
                <div class="text-xs font-semibold uppercase tracking-wider text-emerald-300/90">Saldo Aktif</div>
                <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-white mt-1.5 leading-none break-words">
                    Rp {{ number_format((float) $user->balance, 0, ',', '.') }}
                </div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-900/80 border border-emerald-700/60 text-[#34D399] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-5 sm:p-6 flex items-center justify-between gap-4 card-lift">
            <div class="min-w-0">
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Poin</div>
                <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1.5 leading-none">
                    {{ number_format((int) $user->points, 0, ',', '.') }}
                    <span class="text-base font-bold text-amber-600">Pts</span>
                </div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200/70 text-[#F59E0B] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Responsive Hybrid Table-to-Card Mutation List --}}
    <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-100 flex items-center justify-between gap-3">
            <h2 class="font-display text-base sm:text-lg font-bold text-stone-900">Mutasi Transaksi</h2>
            <span class="tabular-nums text-xs font-semibold text-stone-500">{{ $transactions->count() }} catatan</span>
        </div>

        @if($transactions->isEmpty())
            <div class="p-8 sm:p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-stone-100 text-stone-400 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-stone-600">Belum ada catatan mutasi saldo.</p>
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
                            <th class="px-5 py-3 font-semibold">Keterangan</th>
                            <th class="px-5 py-3 font-semibold text-center">Tipe</th>
                            <th class="px-5 py-3 font-semibold text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($transactions as $tx)
                            @php
                                $isCredit = $tx->type === 'setoran_masuk';
                                $txDate = $tx->created_at ? \Carbon\Carbon::parse($tx->created_at)->format('d M Y H:i') : '-';
                                $txDesc = $tx->description ?: ($tx->deposit?->wasteType?->name ?? '-');
                            @endphp
                            <tr class="hover:bg-stone-50/70 transition-colors">
                                <td class="px-5 py-3.5 text-stone-500 whitespace-nowrap tabular-nums">{{ $txDate }}</td>
                                <td class="px-5 py-3.5 font-medium text-stone-900">{{ $txDesc }}</td>
                                <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                    @if($isCredit)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Masuk
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            {{ $tx->type === 'penarikan' ? 'Penarikan' : ucfirst(str_replace('_', ' ', $tx->type ?? 'Keluar')) }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-right whitespace-nowrap tabular-nums font-bold {{ $isCredit ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $isCredit ? '+' : '-' }}Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile Compact Cards (<768px) --}}
            <div class="md:hidden divide-y divide-stone-100">
                @foreach($transactions as $tx)
                    @php
                        $isCredit = $tx->type === 'setoran_masuk';
                        $txDate = $tx->created_at ? \Carbon\Carbon::parse($tx->created_at)->format('d M Y H:i') : '-';
                        $txDesc = $tx->description ?: ($tx->deposit?->wasteType?->name ?? '-');
                    @endphp
                    <div class="p-4 space-y-2">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 font-semibold text-sm text-stone-900 break-words">
                                {{ $txDesc }}
                            </div>
                            <div class="tabular-nums font-bold text-sm whitespace-nowrap shrink-0 {{ $isCredit ? 'text-emerald-700' : 'text-rose-600' }}">
                                {{ $isCredit ? '+' : '-' }}Rp {{ number_format((float) $tx->amount, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="text-stone-500 tabular-nums">{{ $txDate }}</span>
                            @if($isCredit)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Masuk
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    {{ $tx->type === 'penarikan' ? 'Penarikan' : ucfirst(str_replace('_', ' ', $tx->type ?? 'Keluar')) }}
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

@endsection
