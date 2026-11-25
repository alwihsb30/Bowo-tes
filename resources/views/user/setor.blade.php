@extends('layouts.user', ['title' => 'Setor Sampah — BOWO'])

@section('content')

    {{-- 1-Row Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">Setor Sampah</h1>
        <a href="{{ route('user.dashboard') }}"
           class="inline-flex items-center gap-1.5 text-sm font-semibold text-stone-600 hover:text-stone-900 transition-colors self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Ringkasan</span>
        </a>
    </div>

    <form method="POST" action="{{ route('user.setor.store') }}" class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">
        @csrf

        {{-- Left (3/5): Selectable Waste-Type Cards + Weight, Date, Notes --}}
        <div class="lg:col-span-3 space-y-6 min-w-0">

            {{-- Waste-Type Selector --}}
            <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-5 sm:p-6">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <h2 class="font-display text-base sm:text-lg font-bold text-stone-900">Pilih Jenis Sampah</h2>
                    @if($waste_types->isNotEmpty())
                        <span class="tabular-nums text-xs font-semibold text-stone-500">{{ $waste_types->count() }} kategori aktif</span>
                    @endif
                </div>

                @if($waste_types->isEmpty())
                    <div class="rounded-xl border border-stone-200 bg-stone-50 p-6 text-center text-sm text-stone-500">
                        Belum ada jenis sampah aktif yang tersedia saat ini.
                    </div>
                @else
                    @php
                        $selectedWasteId = old('waste_type_id', $waste_types->first()?->id);
                    @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($waste_types as $w)
                            <label class="relative block cursor-pointer group">
                                <input
                                    type="radio"
                                    name="waste_type_id"
                                    value="{{ $w->id }}"
                                    data-price="{{ (float) $w->price_per_kg }}"
                                    data-name="{{ $w->name }}"
                                    data-category="{{ $w->category }}"
                                    class="sr-only peer"
                                    {{ (string) $selectedWasteId === (string) $w->id ? 'checked' : '' }}
                                    required
                                >
                                <div class="h-full rounded-xl border border-stone-200/90 bg-white p-4 pr-11 transition-all duration-200 hover:border-emerald-300 hover:shadow-xs peer-checked:border-emerald-600 peer-checked:bg-emerald-50/60 peer-checked:ring-2 peer-checked:ring-emerald-600/20 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500 card-lift">
                                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2 py-0.5 rounded-md bg-stone-100 text-stone-600 mb-2">
                                        {{ $w->category }}
                                    </span>
                                    <div class="font-display font-bold text-stone-900 text-sm sm:text-base leading-snug">
                                        {{ $w->name }}
                                    </div>
                                    <div class="tabular-nums text-xs sm:text-sm font-semibold text-emerald-700 mt-1.5">
                                        Rp {{ number_format((float) $w->price_per_kg, 0, ',', '.') }}
                                        <span class="text-stone-400 font-normal">/ kg</span>
                                    </div>
                                </div>
                                <span aria-hidden="true"
                                      class="pointer-events-none absolute top-3.5 right-3.5 w-6 h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center opacity-0 scale-75 transition-all duration-150 peer-checked:opacity-100 peer-checked:scale-100 shadow-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Weight, Date, & Notes Card --}}
            <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-5 sm:p-6 space-y-5">
                <h2 class="font-display text-base sm:text-lg font-bold text-stone-900">Detail Penimbangan</h2>

                <div>
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <label for="weight" class="block text-xs sm:text-sm font-semibold text-stone-700">
                            Berat (kg) <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-1.5">
                            @foreach(['1', '2.5', '5'] as $preset)
                                <button type="button"
                                        data-weight-chip="{{ $preset }}"
                                        class="tabular-nums px-2.5 py-1 rounded-lg border border-stone-200 bg-stone-50 hover:border-emerald-400 hover:bg-emerald-50 text-xs font-semibold text-stone-700 tactile-press transition-colors cursor-pointer">
                                    {{ str_replace('.', ',', $preset) }} kg
                                </button>
                            @endforeach
                        </div>
                    </div>
                    <input
                        type="number"
                        step="0.01"
                        min="0.01"
                        name="weight"
                        id="weight"
                        value="{{ old('weight', '1.00') }}"
                        required
                        placeholder="1.00"
                        class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm font-semibold text-stone-900 tabular-nums transition-colors"
                    >
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="deposit_date" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Tanggal Penyerahan <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="date"
                            name="deposit_date"
                            id="deposit_date"
                            value="{{ old('deposit_date', date('Y-m-d')) }}"
                            required
                            class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm text-stone-900 tabular-nums transition-colors"
                        >
                    </div>
                    <div>
                        <label for="notes" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Catatan (Opsional)
                        </label>
                        <textarea
                            name="notes"
                            id="notes"
                            rows="2"
                            placeholder="Kondisi sampah atau keterangan singkat"
                            class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm text-stone-900 transition-colors"
                        >{{ old('notes') }}</textarea>
                    </div>
                </div>
            </section>
        </div>

        {{-- Right (2/5): Perforated Digital Receipt --}}
        <aside class="lg:col-span-2 lg:sticky lg:top-6 min-w-0">
            <div class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)]">
                {{-- Receipt Header --}}
                <div class="bg-forest-dots rounded-t-2xl p-5 text-white">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-semibold uppercase tracking-widest text-[#34D399]">Struk Estimasi</span>
                        <span id="receipt_waste_cat" class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-emerald-900/80 text-emerald-200 border border-emerald-700/60">
                            -
                        </span>
                    </div>
                    <h2 id="receipt_waste_name" class="font-display text-lg sm:text-xl font-bold text-white mt-2 truncate">
                        Pilih Jenis Sampah
                    </h2>
                </div>

                {{-- Receipt Line Items --}}
                <div class="p-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-stone-500">Harga Satuan</span>
                        <span id="receipt_price" class="tabular-nums font-semibold text-stone-900">Rp 0 / kg</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-stone-500">Berat Setoran</span>
                        <span id="receipt_weight" class="tabular-nums font-semibold text-stone-900">0,00 kg</span>
                    </div>
                </div>

                {{-- Perforated Cut Line with Semi-Circle Notches --}}
                <div class="relative flex items-center" aria-hidden="true">
                    <span class="w-3.5 h-7 -ml-px rounded-r-full bg-[#F5F4EE] border-y border-r border-stone-200/90 shrink-0"></span>
                    <div class="flex-1 border-t-2 border-dashed border-stone-200 mx-1.5"></div>
                    <span class="w-3.5 h-7 -mr-px rounded-l-full bg-[#F5F4EE] border-y border-l border-stone-200/90 shrink-0"></span>
                </div>

                {{-- Live Estimate & Submit --}}
                <div class="p-5 space-y-4">
                    <div id="receipt_estimate_box" class="rounded-xl bg-stone-50 border border-stone-200/80 p-4 estimate-pulse">
                        <div class="text-xs font-semibold uppercase tracking-wider text-stone-500">Estimasi Saldo</div>
                        <div id="est_val" class="font-display tabular-nums text-2xl sm:text-3xl font-extrabold text-emerald-700 mt-1">
                            Rp 0
                        </div>
                        <div class="mt-3 pt-3 border-t border-stone-200/80 flex items-center justify-between text-xs">
                            <span class="font-medium text-stone-500">Estimasi Poin</span>
                            <span id="est_pts" class="font-display tabular-nums text-sm font-bold text-amber-600">+0 Pts</span>
                        </div>
                    </div>

                    <button
                        type="submit"
                        @if($waste_types->isEmpty()) disabled @endif
                        class="w-full bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-semibold py-3 px-4 rounded-xl active:scale-[0.98] tactile-press transition-all duration-200 text-sm inline-flex items-center justify-center gap-2 cursor-pointer shadow-xs"
                    >
                        <span>Kirim Setoran</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </aside>
    </form>

@endsection

@push('scripts')
<script>
(function () {
    const weightInput = document.getElementById('weight');
    const wasteRadios = document.querySelectorAll('input[name="waste_type_id"]');
    const weightChips = document.querySelectorAll('[data-weight-chip]');
    const estValEl = document.getElementById('est_val');
    const estPtsEl = document.getElementById('est_pts');
    const receiptNameEl = document.getElementById('receipt_waste_name');
    const receiptCatEl = document.getElementById('receipt_waste_cat');
    const receiptPriceEl = document.getElementById('receipt_price');
    const receiptWeightEl = document.getElementById('receipt_weight');
    const estimateBox = document.getElementById('receipt_estimate_box');

    let pulseTimer = null;

    function formatRupiah(amount) {
        return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
    }

    function formatWeight(kg) {
        return kg.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' kg';
    }

    function syncWeightChips(currentVal) {
        weightChips.forEach(function (chip) {
            const chipVal = parseFloat(chip.dataset.weightChip);
            const isMatch = !isNaN(currentVal) && Math.abs(currentVal - chipVal) < 0.001;
            chip.classList.toggle('border-emerald-600', isMatch);
            chip.classList.toggle('bg-emerald-50', isMatch);
            chip.classList.toggle('text-emerald-800', isMatch);
        });
    }

    function triggerPulse() {
        if (!estimateBox) return;
        estimateBox.classList.add('ring-2', 'ring-emerald-400/50', 'bg-emerald-50/40');
        window.clearTimeout(pulseTimer);
        pulseTimer = window.setTimeout(function () {
            estimateBox.classList.remove('ring-2', 'ring-emerald-400/50', 'bg-emerald-50/40');
        }, 220);
    }

    function calculateValue(shouldPulse) {
        const checked = document.querySelector('input[name="waste_type_id"]:checked');
        const price = checked ? (parseFloat(checked.dataset.price) || 0) : 0;
        const name = checked ? (checked.dataset.name || 'Pilih Jenis Sampah') : 'Belum Tersedia';
        const category = checked ? (checked.dataset.category || '-') : '-';

        const rawWeight = weightInput ? parseFloat(weightInput.value) : 0;
        const weight = (!isNaN(rawWeight) && rawWeight > 0) ? rawWeight : 0;

        const total = price * weight;
        const points = weight > 0 ? Math.ceil(weight * 10) : 0;

        if (receiptNameEl) receiptNameEl.textContent = name;
        if (receiptCatEl) receiptCatEl.textContent = category;
        if (receiptPriceEl) receiptPriceEl.textContent = formatRupiah(price) + ' / kg';
        if (receiptWeightEl) receiptWeightEl.textContent = formatWeight(weight);
        if (estValEl) estValEl.textContent = formatRupiah(total);
        if (estPtsEl) estPtsEl.textContent = '+' + points.toLocaleString('id-ID') + ' Pts';

        syncWeightChips(weight);

        if (shouldPulse) {
            triggerPulse();
        }
    }

    wasteRadios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            calculateValue(true);
        });
    });

    if (weightInput) {
        weightInput.addEventListener('input', function () {
            calculateValue(true);
        });
        weightInput.addEventListener('change', function () {
            calculateValue(true);
        });
    }

    weightChips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            if (!weightInput) return;
            weightInput.value = parseFloat(chip.dataset.weightChip).toFixed(2);
            calculateValue(true);
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        calculateValue(false);
    });
})();
</script>
@endpush
