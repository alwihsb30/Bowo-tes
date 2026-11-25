@extends('layouts.admin', ['title' => 'Verifikasi & Antrean — Admin BOWO'])

@section('content')
    {{-- 1-Row Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="min-w-0">
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                Verifikasi Setoran
            </h1>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if(count($pending) > 0)
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300/80 tabular-nums">
                    <span class="w-2 h-2 rounded-full bg-[#F59E0B]"></span>
                    {{ count($pending) }} Menunggu Verifikasi
                </span>
            @else
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300/80">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    Antrean Bersih
                </span>
            @endif
        </div>
    </div>

    {{-- 4 Tabular-Nums Metric Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        {{-- Card 1: Nasabah Aktif --}}
        <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] min-w-0">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-stone-500">Nasabah Aktif</span>
                <span class="w-9 h-9 rounded-xl bg-stone-100 text-stone-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
            </div>
            <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                {{ number_format($stats['users'], 0, ',', '.') }}
            </div>
        </div>

        {{-- Card 2: Menunggu Verifikasi (Deep Forest Accent) --}}
        <div class="bg-forest-dots text-white rounded-2xl p-5 border border-emerald-900/60 shadow-sm min-w-0">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-emerald-200/90">Menunggu Verifikasi</span>
                <span class="w-9 h-9 rounded-xl bg-white/10 text-[#F59E0B] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
            </div>
            <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-[#F59E0B] leading-tight">
                {{ number_format($stats['pending'], 0, ',', '.') }}
            </div>
        </div>

        {{-- Card 3: Total Sampah Terverifikasi --}}
        <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] min-w-0">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-stone-500">Total Sampah Terverifikasi</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </span>
            </div>
            <div class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">
                {{ number_format($stats['weight'], 2, ',', '.') }} <span class="text-sm font-bold text-stone-500">kg</span>
            </div>
        </div>

        {{-- Card 4: Nilai Transaksi Terverifikasi --}}
        <div class="bg-white border border-stone-200/90 rounded-2xl p-5 shadow-[0_1px_2px_rgba(0,0,0,0.03)] min-w-0">
            <div class="flex items-center justify-between gap-3 mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-stone-500">Nilai Transaksi Terverifikasi</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </span>
            </div>
            <div class="font-display tabular-nums text-xl sm:text-2xl font-extrabold text-emerald-700 leading-tight break-words">
                Rp {{ number_format($stats['value'], 0, ',', '.') }}
            </div>
        </div>
    </div>

    {{-- Hybrid Table-to-Card Pending Verification Queue --}}
    <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        <div class="px-5 py-4 border-b border-stone-200/80 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-2.5 h-2.5 rounded-full {{ count($pending) > 0 ? 'bg-[#F59E0B]' : 'bg-emerald-500' }} shrink-0"></span>
                <h2 class="font-display font-bold text-base sm:text-lg text-stone-900 truncate">Antrean Setoran Masuk</h2>
            </div>
            <span class="text-xs font-semibold text-stone-500 tabular-nums shrink-0">{{ count($pending) }} item</span>
        </div>

        @if(count($pending) === 0)
            <div class="p-10 text-center">
                <div class="w-12 h-12 mx-auto mb-3 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center border border-emerald-200/70">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <p class="font-display font-bold text-stone-800">Semua setoran telah diproses</p>
                <p class="text-xs text-stone-500 mt-1">Tidak ada pengajuan setoran yang menunggu verifikasi saat ini.</p>
            </div>
        @else
            {{-- Desktop & Tablet View (md+) --}}
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#F5F4EE] border-b border-stone-200 text-stone-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Tanggal</th>
                            <th class="px-4 py-3 font-semibold">Nasabah</th>
                            <th class="px-4 py-3 font-semibold">Jenis Sampah</th>
                            <th class="px-4 py-3 font-semibold text-right">Berat</th>
                            <th class="px-4 py-3 font-semibold text-right">Nilai &amp; Poin</th>
                            <th class="px-4 py-3 font-semibold">Catatan</th>
                            <th class="px-4 py-3 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($pending as $p)
                            @php
                                $formattedDate = is_string($p->deposit_date) ? $p->deposit_date : ($p->deposit_date?->format('d M Y') ?? '-');
                                $nasabahName = $p->user->name ?? '-';
                                $nasabahPhone = $p->user->phone ?? '';
                                $wasteName = $p->wasteType->name ?? '-';
                                $weightLabel = number_format((float) $p->weight, 2, ',', '.') . ' kg';
                                $valueLabel = 'Rp ' . number_format($p->total_value, 0, ',', '.');
                                $pointsLabel = number_format((int) $p->points, 0, ',', '.') . ' Pts';
                            @endphp
                            <tr class="hover:bg-[#F5F4EE]/60 transition-colors">
                                <td class="px-4 py-3.5 text-stone-500 whitespace-nowrap text-xs font-medium">
                                    {{ $formattedDate }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="font-semibold text-stone-900">{{ $nasabahName }}</div>
                                    @if($nasabahPhone !== '')
                                        <div class="text-xs text-stone-500 tabular-nums">{{ $nasabahPhone }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 font-medium text-stone-800">
                                    {{ $wasteName }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-semibold text-stone-900 tabular-nums whitespace-nowrap">
                                    {{ $weightLabel }}
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <div class="font-bold text-emerald-700 tabular-nums">{{ $valueLabel }}</div>
                                    <div class="text-xs font-semibold text-amber-600 tabular-nums">+{{ $pointsLabel }}</div>
                                </td>
                                <td class="px-4 py-3.5 max-w-[210px]">
                                    @if($p->notes)
                                        <span class="text-xs text-stone-600 leading-relaxed break-words">{{ $p->notes }}</span>
                                    @else
                                        <span class="text-xs text-stone-300">—</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">
                                        <button
                                            type="button"
                                            data-verify-trigger
                                            data-deposit-id="{{ $p->id }}"
                                            data-verify-url="{{ route('admin.verify', $p->id) }}"
                                            data-action="verifikasi"
                                            data-nasabah="{{ $nasabahName }}"
                                            data-waste="{{ $wasteName }}"
                                            data-weight="{{ $weightLabel }}"
                                            data-value="{{ $valueLabel }}"
                                            class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-xl text-xs font-semibold tactile-press cursor-pointer"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Verifikasi
                                        </button>
                                        <button
                                            type="button"
                                            data-verify-trigger
                                            data-deposit-id="{{ $p->id }}"
                                            data-verify-url="{{ route('admin.verify', $p->id) }}"
                                            data-action="ditolak"
                                            data-nasabah="{{ $nasabahName }}"
                                            data-waste="{{ $wasteName }}"
                                            data-weight="{{ $weightLabel }}"
                                            data-value="{{ $valueLabel }}"
                                            class="inline-flex items-center gap-1.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 px-3 py-1.5 rounded-xl text-xs font-semibold tactile-press cursor-pointer"
                                        >
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Tolak
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Mobile View (<768px) --}}
            <div class="md:hidden divide-y divide-stone-100">
                @foreach($pending as $p)
                    @php
                        $formattedDate = is_string($p->deposit_date) ? $p->deposit_date : ($p->deposit_date?->format('d M Y') ?? '-');
                        $nasabahName = $p->user->name ?? '-';
                        $nasabahPhone = $p->user->phone ?? '';
                        $wasteName = $p->wasteType->name ?? '-';
                        $weightLabel = number_format((float) $p->weight, 2, ',', '.') . ' kg';
                        $valueLabel = 'Rp ' . number_format($p->total_value, 0, ',', '.');
                        $pointsLabel = number_format((int) $p->points, 0, ',', '.') . ' Pts';
                    @endphp
                    <div class="p-4 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <div class="font-bold text-stone-900 truncate">{{ $nasabahName }}</div>
                                @if($nasabahPhone !== '')
                                    <div class="text-xs text-stone-500 tabular-nums">{{ $nasabahPhone }}</div>
                                @endif
                            </div>
                            <span class="text-[11px] font-semibold text-stone-500 bg-[#F5F4EE] px-2.5 py-1 rounded-lg shrink-0">
                                {{ $formattedDate }}
                            </span>
                        </div>

                        <div class="bg-[#F5F4EE] rounded-xl p-3 grid grid-cols-2 gap-2.5 text-xs">
                            <div class="col-span-2 flex items-center justify-between gap-2">
                                <span class="text-stone-500">Jenis Sampah</span>
                                <span class="font-semibold text-stone-900 text-right">{{ $wasteName }}</span>
                            </div>
                            <div>
                                <span class="text-stone-500 block">Berat</span>
                                <span class="font-bold text-stone-900 tabular-nums">{{ $weightLabel }}</span>
                            </div>
                            <div class="text-right">
                                <span class="text-stone-500 block">Nilai &amp; Poin</span>
                                <span class="font-bold text-emerald-700 tabular-nums">{{ $valueLabel }}</span>
                                <span class="text-amber-600 font-semibold tabular-nums ml-1">(+{{ $pointsLabel }})</span>
                            </div>
                            @if($p->notes)
                                <div class="col-span-2 pt-1.5 border-t border-stone-200/70 text-stone-600 break-words">
                                    <span class="text-stone-400">Catatan:</span> {{ $p->notes }}
                                </div>
                            @endif
                        </div>

                        <div class="grid grid-cols-2 gap-2.5">
                            <button
                                type="button"
                                data-verify-trigger
                                data-deposit-id="{{ $p->id }}"
                                data-verify-url="{{ route('admin.verify', $p->id) }}"
                                data-action="verifikasi"
                                data-nasabah="{{ $nasabahName }}"
                                data-waste="{{ $wasteName }}"
                                data-weight="{{ $weightLabel }}"
                                data-value="{{ $valueLabel }}"
                                class="w-full inline-flex items-center justify-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2.5 rounded-xl text-xs font-semibold tactile-press cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Verifikasi
                            </button>
                            <button
                                type="button"
                                data-verify-trigger
                                data-deposit-id="{{ $p->id }}"
                                data-verify-url="{{ route('admin.verify', $p->id) }}"
                                data-action="ditolak"
                                data-nasabah="{{ $nasabahName }}"
                                data-waste="{{ $wasteName }}"
                                data-weight="{{ $weightLabel }}"
                                data-value="{{ $valueLabel }}"
                                class="w-full inline-flex items-center justify-center gap-1.5 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white border border-rose-200 hover:border-rose-600 px-3 py-2.5 rounded-xl text-xs font-semibold tactile-press cursor-pointer"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Tolak
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- HTML5 <dialog> Confirmation Modal --}}
    <dialog
        id="verify-modal"
        aria-labelledby="verify-modal-title"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-stone-200 bg-white p-0 text-stone-900 shadow-2xl"
    >
        <div class="p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div id="verify-modal-icon-wrap" class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <h3 id="verify-modal-title" class="font-display font-bold text-lg text-stone-900 leading-snug">
                        Konfirmasi Verifikasi Setoran
                    </h3>
                </div>
                <button
                    type="button"
                    id="verify-modal-close"
                    aria-label="Tutup dialog"
                    class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-colors cursor-pointer shrink-0"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="bg-[#F5F4EE] border border-stone-200/80 rounded-xl p-4 space-y-2.5 text-sm mb-4">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-stone-500">Nasabah</span>
                    <span id="verify-modal-nasabah" class="font-semibold text-stone-900 text-right">-</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-stone-500">Jenis Sampah</span>
                    <span id="verify-modal-waste" class="font-semibold text-stone-900 text-right">-</span>
                </div>
                <div class="flex items-center justify-between gap-3">
                    <span class="text-stone-500">Berat</span>
                    <span id="verify-modal-weight" class="font-bold text-stone-900 tabular-nums text-right">-</span>
                </div>
                <div class="flex items-center justify-between gap-3 pt-2 border-t border-stone-200">
                    <span class="text-stone-500">Nilai</span>
                    <span id="verify-modal-value" class="font-display font-extrabold text-emerald-700 tabular-nums text-right">-</span>
                </div>
            </div>

            <p id="verify-modal-desc" class="text-xs text-stone-500 leading-relaxed mb-5">
                Saldo dan poin akan langsung ditambahkan ke akun nasabah setelah verifikasi dikonfirmasi.
            </p>

            <form id="verify-modal-form" method="POST" action="" class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                @csrf
                <input type="hidden" name="deposit_id" id="verify-modal-deposit-id" value="">
                <input type="hidden" name="action" id="verify-modal-action" value="">

                <button
                    type="button"
                    id="verify-modal-cancel"
                    class="px-4 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-sm font-semibold tactile-press cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    id="verify-modal-submit"
                    class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press cursor-pointer"
                >
                    Ya, Verifikasi
                </button>
            </form>
        </div>
    </dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('verify-modal');
    if (!modal) return;

    const form = document.getElementById('verify-modal-form');
    const titleEl = document.getElementById('verify-modal-title');
    const iconWrap = document.getElementById('verify-modal-icon-wrap');
    const descEl = document.getElementById('verify-modal-desc');
    const nasabahEl = document.getElementById('verify-modal-nasabah');
    const wasteEl = document.getElementById('verify-modal-waste');
    const weightEl = document.getElementById('verify-modal-weight');
    const valueEl = document.getElementById('verify-modal-value');
    const depositIdInput = document.getElementById('verify-modal-deposit-id');
    const actionInput = document.getElementById('verify-modal-action');
    const submitBtn = document.getElementById('verify-modal-submit');
    const cancelBtn = document.getElementById('verify-modal-cancel');
    const closeBtn = document.getElementById('verify-modal-close');

    document.addEventListener('click', function (event) {
        const trigger = event.target.closest('[data-verify-trigger]');
        if (!trigger) return;

        const action = trigger.dataset.action === 'ditolak' ? 'ditolak' : 'verifikasi';
        const isReject = action === 'ditolak';

        form.action = trigger.dataset.verifyUrl || '';
        depositIdInput.value = trigger.dataset.depositId || '';
        actionInput.value = action;

        nasabahEl.textContent = trigger.dataset.nasabah || '-';
        wasteEl.textContent = trigger.dataset.waste || '-';
        weightEl.textContent = trigger.dataset.weight || '-';
        valueEl.textContent = trigger.dataset.value || '-';

        if (isReject) {
            titleEl.textContent = 'Konfirmasi Penolakan Setoran';
            descEl.textContent = 'Setoran ini akan ditandai sebagai ditolak. Saldo dan poin nasabah tidak akan berubah.';
            iconWrap.className = 'w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0';
            iconWrap.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';
            submitBtn.className = 'px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold tactile-press cursor-pointer';
            submitBtn.textContent = 'Ya, Tolak Setoran';
        } else {
            titleEl.textContent = 'Konfirmasi Verifikasi Setoran';
            descEl.textContent = 'Saldo dan poin akan langsung ditambahkan ke akun nasabah setelah verifikasi dikonfirmasi.';
            iconWrap.className = 'w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0';
            iconWrap.innerHTML = '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
            submitBtn.className = 'px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold tactile-press cursor-pointer';
            submitBtn.textContent = 'Ya, Verifikasi';
        }

        modal.showModal();
    });

    if (cancelBtn) {
        cancelBtn.addEventListener('click', function () {
            modal.close();
        });
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function () {
            modal.close();
        });
    }

    modal.addEventListener('click', function (event) {
        if (event.target === modal) {
            modal.close();
        }
    });
});
</script>
@endpush
