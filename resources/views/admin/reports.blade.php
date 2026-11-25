@extends('layouts.admin', ['title' => 'Laporan Rekapitulasi — BOWO'])

@section('content')

    {{-- ===== HEADER DI LAYAR (Hanya tampil di monitor, disembunyikan saat cetak) ===== --}}
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 flex items-center justify-center p-2 shrink-0">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-9 w-auto">
            </div>
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-slate-800">Laporan Rekapitulasi Sistem</h1>
                <p class="text-xs sm:text-sm text-slate-500">Bank of Waste Online (BOWO) — Data Setoran & Transaksi</p>
            </div>
        </div>
        <button onclick="window.print()" class="w-full sm:w-auto bg-emerald-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-emerald-700 shadow-md shadow-emerald-600/20 transition flex items-center justify-center gap-2 text-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Cetak / Simpan PDF</span>
        </button>
    </div>

    {{-- ===== KOP LAPORAN RESMI (Tampil elegan saat dicetak) ===== --}}
    <div class="hidden print:block mb-5">
        <div class="flex items-center justify-between border-b-2 border-slate-900 pb-3 mb-1">
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/images/bowo.png') }}" alt="BOWO Logo" class="h-12 w-auto">
                <div>
                    <h2 class="text-lg font-black tracking-wider text-slate-900 uppercase">BANK OF WASTE ONLINE (BOWO)</h2>
                    <p class="text-[10pt] text-slate-600 font-medium">Sistem Digitalisasi Manajemen Bank Sampah Berkelanjutan</p>
                    <p class="text-[8pt] text-slate-500">Jl. Lingkungan Lestari No. 1 • Email: official@bowo.id • Website: www.bowo.id</p>
                </div>
            </div>
            <div class="text-right text-[8.5pt] text-slate-600 leading-tight">
                <div class="font-bold text-slate-800 text-[9pt]">DOKUMEN LAPORAN</div>
                <div>Tgl Cetak: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }} WIB</div>
                <div>Admin: <b>{{ auth()->user()->name ?? 'Administrator' }}</b></div>
            </div>
        </div>
        <div class="border-b border-slate-400 mb-3"></div>
        <div class="text-center py-1">
            <h3 class="text-[12pt] font-black uppercase text-slate-900 tracking-wide underline underline-offset-4">
                LAPORAN REKAPITULASI DATA SETORAN SAMPAH
            </h3>
        </div>
    </div>

    {{-- ===== 3 KARTU RINGKASAN STATISTIK ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5 sm:gap-5 mb-6 print:mb-4 print:gap-3">
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm print:shadow-none print:border-slate-300 print:rounded-lg print:p-2.5">
            <div class="text-slate-500 text-xs font-semibold uppercase tracking-wider print:text-[8pt]">Total Volume Sampah</div>
            <div class="text-xl sm:text-2xl font-black text-slate-800 mt-1 print:text-[12pt] print:mt-0.5">
                {{ number_format($total_volume, 1, ',', '.') }} <span class="text-xs sm:text-sm font-bold text-slate-500 print:text-[8pt]">kg</span>
            </div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm print:shadow-none print:border-slate-300 print:rounded-lg print:p-2.5">
            <div class="text-slate-500 text-xs font-semibold uppercase tracking-wider print:text-[8pt]">Total Nilai Transaksi</div>
            <div class="text-xl sm:text-2xl font-black text-emerald-600 mt-1 print:text-[12pt] print:mt-0.5">
                Rp {{ number_format($total_cashout, 0, ',', '.') }}
            </div>
        </div>
        <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm print:shadow-none print:border-slate-300 print:rounded-lg print:p-2.5">
            <div class="text-slate-500 text-xs font-semibold uppercase tracking-wider print:text-[8pt]">Total Poin Disalurkan</div>
            <div class="text-xl sm:text-2xl font-black text-amber-500 mt-1 print:text-[12pt] print:mt-0.5">
                {{ number_format($total_points, 0, ',', '.') }} <span class="text-xs sm:text-sm font-bold text-slate-500 print:text-[8pt]">Pts</span>
            </div>
        </div>
    </div>

    {{-- ===== TABEL REKAPITULASI ===== --}}
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 sm:p-6 print:shadow-none print:border-none print:p-0">
        <div class="overflow-x-auto print:overflow-visible">
            <table class="w-full text-left text-xs sm:text-sm print-table border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 print:bg-slate-100">
                    <tr>
                        <th class="p-2.5 text-center w-[5%] font-bold">No</th>
                        <th class="p-2.5 w-[14%] font-bold">Tanggal</th>
                        <th class="p-2.5 w-[20%] font-bold">Nasabah</th>
                        <th class="p-2.5 w-[20%] font-bold">Jenis Sampah</th>
                        <th class="p-2.5 text-right w-[11%] font-bold">Berat</th>
                        <th class="p-2.5 text-right w-[14%] font-bold">Total Nilai</th>
                        <th class="p-2.5 w-[16%] font-bold">Catatan</th>
                        <th class="p-2.5 text-center w-[10%] font-bold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 print:divide-slate-300">
                    @forelse ($reports as $index => $r)
                        <tr class="hover:bg-slate-50/70 transition print:hover:bg-transparent">
                            <td class="p-2.5 text-center text-slate-500 print:text-slate-800 font-medium">
                                {{ $index + 1 }}
                            </td>
                            <td class="p-2.5 text-slate-600 print:text-slate-800 whitespace-nowrap">
                                {{ is_string($r->deposit_date) ? $r->deposit_date : $r->deposit_date?->format('d/m/Y') }}
                            </td>
                            <td class="p-2.5 font-bold text-slate-800">
                                {{ $r->user->name ?? 'Nasabah' }}
                            </td>
                            <td class="p-2.5 text-slate-700">
                                {{ $r->wasteType->name ?? '-' }}
                            </td>
                            <td class="p-2.5 text-right font-semibold text-slate-800 whitespace-nowrap">
                                {{ number_format((float)$r->weight, 2, ',', '.') }} kg
                            </td>
                            <td class="p-2.5 text-right font-bold text-emerald-600 print:text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($r->total_value, 0, ',', '.') }}
                            </td>
                            <td class="p-2.5 text-slate-600 print:text-[8pt] leading-tight break-words">
                                {{ $r->notes ?: '-' }}
                            </td>
                            <td class="p-2.5 text-center whitespace-nowrap">
                                @if($r->status === 'diverifikasi')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 print:bg-transparent print:border print:border-emerald-700 print:text-emerald-900">
                                        Diverifikasi
                                    </span>
                                @elseif($r->status === 'ditolak')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800 print:bg-transparent print:border print:border-red-700 print:text-red-900">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 print:bg-transparent print:border print:border-amber-700 print:text-amber-900">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-slate-400">Belum ada data setoran sampah.</td>
                        </tr>
                    @endforelse
                </tbody>
                @if(count($reports) > 0)
                    <tfoot class="bg-slate-50 font-bold border-t-2 border-slate-300 print:bg-slate-100">
                        <tr>
                            <td colspan="4" class="p-2.5 text-center text-slate-800 uppercase tracking-wide">
                                Total Keseluruhan ({{ count($reports) }} Data)
                            </td>
                            <td class="p-2.5 text-right text-slate-900 whitespace-nowrap">
                                {{ number_format($total_volume, 2, ',', '.') }} kg
                            </td>
                            <td class="p-2.5 text-right text-emerald-700 print:text-slate-900 whitespace-nowrap">
                                Rp {{ number_format($total_cashout, 0, ',', '.') }}
                            </td>
                            <td colspan="2" class="p-2.5 text-center text-slate-500 text-xs">
                                Terverifikasi
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>

    {{-- ===== LEMBAR PENGESAHAN / TANDA TANGAN (Hanya muncul saat cetak) ===== --}}
    <div class="hidden print:block mt-8 pt-4">
        <div class="flex justify-between items-start text-[9.5pt]">
            <div class="max-w-[55%] text-slate-600 leading-relaxed">
                <b>Catatan Sistem:</b>
                <p class="text-[8.5pt] mt-1 text-slate-500">
                    Laporan ini dicetak secara otomatis melalui Aplikasi Bank of Waste Online (BOWO) dan berlaku sebagai rekapitulasi data resmi operasional bank sampah.
                </p>
            </div>
            <div class="text-center min-w-[200px] text-slate-800">
                <div>Dicetak pada: {{ \Carbon\Carbon::now()->format('d/m/Y') }}</div>
                <div class="mt-1 font-semibold">Penanggung Jawab Operasional,</div>
                <div class="h-16"></div>
                <div class="font-bold underline underline-offset-2">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="text-[8pt] text-slate-500">ID / Petugas: {{ auth()->user()->username ?? 'admin' }}</div>
            </div>
        </div>
    </div>

@endsection
