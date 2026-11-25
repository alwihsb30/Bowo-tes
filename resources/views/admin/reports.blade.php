@extends('layouts.admin', ['title' => 'Laporan Rekapitulasi — Admin BOWO'])

@section('content')

    {{-- Screen Header (.no-print) --}}
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div class="min-w-0">
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                Laporan Rekapitulasi
            </h1>
        </div>
        <button
            type="button"
            onclick="window.print()"
            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl font-semibold text-sm shadow-xs tactile-press cursor-pointer shrink-0"
        >
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak Laporan (PDF / A4)</span>
        </button>
    </div>

    {{-- Print-Only A4 Letterhead --}}
    <div class="hidden print:block mb-5">
        <div class="flex items-center justify-between border-b-2 border-stone-900 pb-3 mb-1">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-12 w-auto">
                <div>
                    <h2 class="font-display text-lg font-extrabold tracking-wider text-stone-900 uppercase">BANK OF WASTE ONLINE (BOWO)</h2>
                    <p class="text-[10pt] text-stone-600 font-medium">Sistem Digitalisasi Manajemen Bank Sampah Berkelanjutan</p>
                    <p class="text-[8pt] text-stone-500">Jl. Lingkungan Lestari No. 1 • Email: official@bowo.id • Website: www.bowo.id</p>
                </div>
            </div>
            <div class="text-right text-[8.5pt] text-stone-600 leading-tight">
                <div class="font-bold text-stone-900 text-[9pt]">DOKUMEN LAPORAN</div>
                <div class="tabular-nums">Tgl Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</div>
                <div>Admin: <b>{{ auth()->user()->name ?? 'Administrator' }}</b></div>
            </div>
        </div>
        <div class="border-b border-stone-400 mb-3"></div>
        <div class="text-center py-1">
            <h3 class="font-display text-[12pt] font-extrabold uppercase text-stone-900 tracking-wide underline underline-offset-4">
                LAPORAN REKAPITULASI DATA SETORAN SAMPAH
            </h3>
        </div>
    </div>

    {{-- 3 Tabular-Nums Summary Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6 print:mb-4 print:gap-3">
        <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] print:shadow-none print:border-stone-300 print:rounded-lg print:p-2.5 min-w-0">
            <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 print:text-[8pt]">
                Total Volume Terverifikasi
            </div>
            <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-stone-900 mt-1.5 print:text-[12pt] print:mt-0.5 leading-tight">
                {{ number_format($total_volume, 2, ',', '.') }} <span class="text-sm font-bold text-stone-500 print:text-[8pt]">kg</span>
            </div>
        </div>

        <div class="bg-forest-dots text-white rounded-2xl p-5 border border-emerald-900/60 shadow-sm print:bg-none print:bg-white print:text-stone-900 print:shadow-none print:border-stone-300 print:rounded-lg print:p-2.5 min-w-0">
            <div class="text-xs font-semibold uppercase tracking-wider text-emerald-200/90 print:text-stone-500 print:text-[8pt]">
                Total Nilai Transaksi
            </div>
            <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-[#34D399] print:text-stone-900 mt-1.5 print:text-[12pt] print:mt-0.5 leading-tight break-words">
                Rp {{ number_format($total_cashout, 0, ',', '.') }}
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] print:shadow-none print:border-stone-300 print:rounded-lg print:p-2.5 min-w-0">
            <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 print:text-[8pt]">
                Total Poin Disalurkan
            </div>
            <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-amber-600 print:text-stone-900 mt-1.5 print:text-[12pt] print:mt-0.5 leading-tight">
                {{ number_format($total_points, 0, ',', '.') }} <span class="text-sm font-bold text-stone-500 print:text-[8pt]">Pts</span>
            </div>
        </div>
    </div>

    {{-- Responsive Hybrid Table-to-Card + Print Table --}}
    <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden print:shadow-none print:border-none print:rounded-none">
        <div class="no-print px-5 py-4 border-b border-stone-200/80 flex items-center justify-between gap-3">
            <h2 class="font-display font-bold text-base sm:text-lg text-stone-900 truncate">
                Riwayat Seluruh Setoran
            </h2>
            <span class="text-xs font-semibold text-stone-500 tabular-nums shrink-0">{{ count($reports) }} data</span>
        </div>

        @if(count($reports) === 0)
            <div class="p-10 text-center">
                <p class="font-display font-bold text-stone-700">Belum ada data setoran</p>
                <p class="text-xs text-stone-500 mt-1">Rekapitulasi akan tampil setelah nasabah mengajukan setoran sampah.</p>
            </div>
        @else
            {{-- Mobile Screen Cards (<768px only, hidden in print) --}}
            <div class="md:hidden print:hidden divide-y divide-stone-100">
                @foreach($reports as $index => $r)
                    @php
                        $formattedDate = is_string($r->deposit_date) ? $r->deposit_date : ($r->deposit_date?->format('d/m/Y') ?? '-');
                    @endphp
                    <div class="p-4 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-[11px] font-semibold text-stone-400 tabular-nums">#{{ $index + 1 }} • {{ $formattedDate }}</div>
                                <div class="font-bold text-stone-900 truncate">{{ $r->user->name ?? 'Nasabah' }}</div>
                            </div>
                            @if($r->status === 'diverifikasi')
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 shrink-0">
                                    Diverifikasi
                                </span>
                            @elseif($r->status === 'ditolak')
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-800 border border-rose-200 shrink-0">
                                    Ditolak
                                </span>
                            @else
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 shrink-0">
                                    Menunggu
                                </span>
                            @endif
                        </div>

                        <div class="bg-[#F5F4EE] rounded-xl p-3 grid grid-cols-3 gap-2 text-xs">
                            <div class="col-span-3 flex items-center justify-between gap-2 pb-1.5 border-b border-stone-200/70">
                                <span class="text-stone-500">Jenis Sampah</span>
                                <span class="font-semibold text-stone-900 text-right">{{ $r->wasteType->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-stone-500 block">Berat</span>
                                <span class="font-bold text-stone-900 tabular-nums">{{ number_format((float) $r->weight, 2, ',', '.') }} kg</span>
                            </div>
                            <div>
                                <span class="text-stone-500 block">Nilai</span>
                                <span class="font-bold text-emerald-700 tabular-nums">Rp {{ number_format($r->total_value, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-stone-500 block">Poin</span>
                                <span class="font-bold text-amber-600 tabular-nums">{{ number_format((int) $r->points, 0, ',', '.') }} Pts</span>
                            </div>
                            @if($r->notes)
                                <div class="col-span-3 pt-1.5 border-t border-stone-200/70 text-stone-600 break-words">
                                    <span class="text-stone-400">Catatan:</span> {{ $r->notes }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="p-4 bg-[#F5F4EE] border-t border-stone-200">
                    <div class="text-xs font-bold uppercase tracking-wider text-stone-600 mb-2">
                        Total Terverifikasi ({{ count($reports) }} Data)
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-xs">
                        <div>
                            <span class="text-stone-500 block">Berat</span>
                            <span class="font-display font-extrabold text-stone-900 tabular-nums">{{ number_format($total_volume, 2, ',', '.') }} kg</span>
                        </div>
                        <div>
                            <span class="text-stone-500 block">Nilai</span>
                            <span class="font-display font-extrabold text-emerald-700 tabular-nums">Rp {{ number_format($total_cashout, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-right">
                            <span class="text-stone-500 block">Poin</span>
                            <span class="font-display font-extrabold text-amber-600 tabular-nums">{{ number_format($total_points, 0, ',', '.') }} Pts</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Desktop & Print Table (md+ and print) --}}
            <div class="hidden md:block print:block overflow-x-auto print:overflow-visible">
                <table class="w-full text-left text-xs sm:text-sm print-table border-collapse">
                    <thead class="bg-[#F5F4EE] border-b border-stone-200 text-stone-700 text-xs uppercase tracking-wider print:bg-stone-100">
                        <tr>
                            <th class="p-3 text-center font-semibold w-[5%]">No</th>
                            <th class="p-3 font-semibold w-[11%]">Tanggal</th>
                            <th class="p-3 font-semibold w-[16%]">Nasabah</th>
                            <th class="p-3 font-semibold w-[16%]">Jenis Sampah</th>
                            <th class="p-3 text-right font-semibold w-[10%]">Berat (kg)</th>
                            <th class="p-3 text-right font-semibold w-[13%]">Nilai (Rp)</th>
                            <th class="p-3 text-right font-semibold w-[9%]">Poin</th>
                            <th class="p-3 text-center font-semibold w-[10%]">Status</th>
                            <th class="p-3 font-semibold w-[10%]">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 print:divide-stone-300">
                        @foreach($reports as $index => $r)
                            @php
                                $formattedDate = is_string($r->deposit_date) ? $r->deposit_date : ($r->deposit_date?->format('d/m/Y') ?? '-');
                            @endphp
                            <tr class="hover:bg-[#F5F4EE]/60 transition-colors print:hover:bg-transparent">
                                <td class="p-3 text-center text-stone-500 print:text-stone-900 font-medium tabular-nums">
                                    {{ $index + 1 }}
                                </td>
                                <td class="p-3 text-stone-600 print:text-stone-900 whitespace-nowrap tabular-nums">
                                    {{ $formattedDate }}
                                </td>
                                <td class="p-3 font-semibold text-stone-900">
                                    {{ $r->user->name ?? 'Nasabah' }}
                                </td>
                                <td class="p-3 text-stone-700 print:text-stone-900">
                                    {{ $r->wasteType->name ?? '-' }}
                                </td>
                                <td class="p-3 text-right font-semibold text-stone-900 tabular-nums whitespace-nowrap">
                                    {{ number_format((float) $r->weight, 2, ',', '.') }} kg
                                </td>
                                <td class="p-3 text-right font-bold text-emerald-700 print:text-stone-900 tabular-nums whitespace-nowrap">
                                    Rp {{ number_format($r->total_value, 0, ',', '.') }}
                                </td>
                                <td class="p-3 text-right font-semibold text-amber-600 print:text-stone-900 tabular-nums whitespace-nowrap">
                                    {{ number_format((int) $r->points, 0, ',', '.') }} Pts
                                </td>
                                <td class="p-3 text-center whitespace-nowrap">
                                    @if($r->status === 'diverifikasi')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 print:bg-transparent print:border-emerald-700 print:text-emerald-900">
                                            Diverifikasi
                                        </span>
                                    @elseif($r->status === 'ditolak')
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-rose-50 text-rose-800 border border-rose-200 print:bg-transparent print:border-rose-700 print:text-rose-900">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200 print:bg-transparent print:border-amber-700 print:text-amber-900">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3 text-stone-600 print:text-[8pt] leading-snug break-words">
                                    {{ $r->notes ?: '—' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-[#F5F4EE] font-bold border-t-2 border-stone-300 print:bg-stone-100">
                        <tr>
                            <td colspan="4" class="p-3 text-stone-800 uppercase tracking-wide text-xs">
                                Total Terverifikasi ({{ count($reports) }} Data)
                            </td>
                            <td class="p-3 text-right text-stone-900 tabular-nums whitespace-nowrap">
                                {{ number_format($total_volume, 2, ',', '.') }} kg
                            </td>
                            <td class="p-3 text-right text-emerald-700 print:text-stone-900 tabular-nums whitespace-nowrap">
                                Rp {{ number_format($total_cashout, 0, ',', '.') }}
                            </td>
                            <td class="p-3 text-right text-amber-600 print:text-stone-900 tabular-nums whitespace-nowrap">
                                {{ number_format($total_points, 0, ',', '.') }} Pts
                            </td>
                            <td colspan="2" class="p-3 text-center text-stone-500 text-xs font-semibold">
                                Rekapitulasi Sah
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>

    {{-- Print-Only Sign-Off --}}
    <div class="hidden print:block mt-8 pt-4">
        <div class="flex justify-between items-start text-[9.5pt]">
            <div class="max-w-[55%] text-stone-600 leading-relaxed">
                <b>Catatan Sistem:</b>
                <p class="text-[8.5pt] mt-1 text-stone-500">
                    Laporan ini dicetak secara otomatis melalui Aplikasi Bank of Waste Online (BOWO) dan berlaku sebagai rekapitulasi data resmi operasional bank sampah.
                </p>
            </div>
            <div class="text-center min-w-[200px] text-stone-800">
                <div>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
                <div class="mt-1 font-semibold">Penanggung Jawab Operasional,</div>
                <div class="h-16"></div>
                <div class="font-bold underline underline-offset-2">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="text-[8pt] text-stone-500">ID / Petugas: {{ auth()->user()->username ?? 'admin' }}</div>
            </div>
        </div>
    </div>

@endsection
