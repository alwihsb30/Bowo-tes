@extends('layouts.admin', ['title' => 'Kelola Jenis Sampah — Admin BOWO'])

@section('content')
    @php
        $isOldEdit = !empty(old('id'));
        $oldEditRecord = $isOldEdit ? $types->firstWhere('id', (int) old('id')) : null;
        $oldEditName = old('name') ?: ($oldEditRecord->name ?? ('#' . old('id')));
        $activeCount = $types->where('status', 'active')->count();
        $inactiveCount = $types->where('status', '!=', 'active')->count();
    @endphp

    {{-- 1-Row Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div class="min-w-0">
            <h1 class="font-display text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                Kelola Jenis Sampah
            </h1>
        </div>
        <div class="flex flex-wrap items-center gap-2 shrink-0">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-900 border border-emerald-300/80 tabular-nums">
                {{ $activeCount }} Aktif
            </span>
            @if($inactiveCount > 0)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-stone-200/80 text-stone-700 border border-stone-300 tabular-nums">
                    {{ $inactiveCount }} Nonaktif
                </span>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        {{-- Add / Edit Form Card --}}
        <div
            id="waste-form-card"
            class="lg:col-span-4 bg-white p-5 sm:p-6 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] border transition-all duration-200 {{ $isOldEdit ? 'border-[#F59E0B] ring-2 ring-[#F59E0B]/25' : 'border-stone-200/90' }}"
        >
            <div class="flex items-start justify-between gap-3 mb-4">
                <div class="min-w-0 space-y-1.5">
                    <div
                        id="edit-mode-badge"
                        class="{{ $isOldEdit ? 'inline-flex' : 'hidden' }} items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-[#F59E0B]/60 max-w-full"
                    >
                        <span class="w-2 h-2 rounded-full bg-[#F59E0B] shrink-0"></span>
                        <span id="edit-mode-label" class="truncate">Mode Edit: {{ $oldEditName }}</span>
                    </div>
                    <h2 id="form_title" class="font-display font-bold text-lg text-stone-900">
                        {{ $isOldEdit ? 'Edit Jenis Sampah' : 'Tambah Jenis Sampah' }}
                    </h2>
                </div>
                <button
                    type="button"
                    id="btn_reset"
                    class="{{ $isOldEdit ? 'inline-flex' : 'hidden' }} items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-stone-100 hover:bg-stone-200 text-stone-700 tactile-press cursor-pointer shrink-0"
                >
                    Batal Edit
                </button>
            </div>

            <form method="POST" action="{{ route('admin.wastes.store') }}" class="space-y-4 text-sm">
                @csrf
                <input type="hidden" name="id" id="edit_id" value="{{ old('id') }}">

                <div>
                    <label for="edit_name" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Nama Sampah <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="name"
                        id="edit_name"
                        value="{{ old('name') }}"
                        maxlength="50"
                        required
                        placeholder="Contoh: Botol Plastik PET"
                        class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors"
                    >
                </div>

                <div>
                    <label for="edit_category" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Kategori <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="text"
                        name="category"
                        id="edit_category"
                        value="{{ old('category') }}"
                        maxlength="50"
                        required
                        placeholder="Contoh: Plastik, Kardus, Kertas, Logam"
                        class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors"
                    >
                </div>

                <div>
                    <label for="edit_price" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Harga Per Kg (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="100"
                        min="0"
                        name="price_per_kg"
                        id="edit_price"
                        value="{{ old('price_per_kg') }}"
                        required
                        placeholder="Contoh: 5000"
                        class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl text-stone-900 tabular-nums placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors"
                    >
                </div>

                <div>
                    <label for="edit_description" class="block text-xs font-semibold uppercase tracking-wider text-stone-600 mb-1.5">
                        Deskripsi
                    </label>
                    <textarea
                        name="description"
                        id="edit_description"
                        rows="3"
                        maxlength="1000"
                        placeholder="Keterangan kondisi atau standar pilahan sampah"
                        class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl text-stone-900 placeholder:text-stone-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors"
                    >{{ old('description') }}</textarea>
                </div>

                <button
                    type="submit"
                    id="btn_submit"
                    class="w-full px-4 py-3 rounded-xl font-semibold text-white tactile-press cursor-pointer {{ $isOldEdit ? 'bg-amber-600 hover:bg-amber-700' : 'bg-emerald-600 hover:bg-emerald-700' }}"
                >
                    {{ $isOldEdit ? 'Perbarui Data' : 'Simpan Data' }}
                </button>
            </form>
        </div>

        {{-- Hybrid Table-to-Card Waste Types List --}}
        <div class="lg:col-span-8 bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden min-w-0">
            <div class="px-5 py-4 border-b border-stone-200/80 flex items-center justify-between gap-3">
                <h2 class="font-display font-bold text-base sm:text-lg text-stone-900 truncate">
                    Daftar Jenis &amp; Harga Sampah
                </h2>
                <span class="text-xs font-semibold text-stone-500 tabular-nums shrink-0">{{ count($types) }} jenis</span>
            </div>

            @if(count($types) === 0)
                <div class="p-10 text-center">
                    <p class="font-display font-bold text-stone-700">Belum ada jenis sampah</p>
                    <p class="text-xs text-stone-500 mt-1">Tambahkan jenis sampah pertama melalui formulir di samping.</p>
                </div>
            @else
                {{-- Desktop & Tablet View (md+) --}}
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#F5F4EE] border-b border-stone-200 text-stone-600 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Jenis Sampah</th>
                                <th class="px-4 py-3 font-semibold">Kategori</th>
                                <th class="px-4 py-3 font-semibold text-right">Harga / Kg</th>
                                <th class="px-4 py-3 font-semibold text-center">Status</th>
                                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($types as $t)
                                @php
                                    $isActive = $t->status === 'active';
                                    $wastePayload = [
                                        'id' => $t->id,
                                        'name' => $t->name,
                                        'category' => $t->category,
                                        'price_per_kg' => (float) $t->price_per_kg,
                                        'description' => $t->description ?? '',
                                    ];
                                @endphp
                                <tr class="hover:bg-[#F5F4EE]/60 transition-colors {{ !$isActive ? 'bg-stone-50/70' : '' }}">
                                    <td class="px-4 py-3.5 max-w-[260px]">
                                        <div class="font-semibold text-stone-900">{{ $t->name }}</div>
                                        @if($t->description)
                                            <p class="text-xs text-stone-500 mt-0.5 line-clamp-2 break-words">{{ $t->description }}</p>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="inline-block bg-stone-100 text-stone-700 border border-stone-200/80 px-2.5 py-0.5 rounded-lg text-xs font-medium">
                                            {{ $t->category }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right font-bold text-emerald-700 tabular-nums whitespace-nowrap">
                                        Rp {{ number_format($t->price_per_kg, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        @if($isActive)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <button
                                                type="button"
                                                data-edit-waste
                                                data-waste="{{ json_encode($wastePayload) }}"
                                                class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold border border-emerald-200/80 tactile-press cursor-pointer"
                                            >
                                                Edit
                                            </button>
                                            <button
                                                type="button"
                                                data-delete-waste
                                                data-waste-name="{{ $t->name }}"
                                                data-waste-status="{{ $t->status }}"
                                                data-delete-url="{{ route('admin.wastes.delete', $t->id) }}"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-semibold border border-rose-200 hover:border-rose-600 tactile-press cursor-pointer"
                                            >
                                                Hapus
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
                    @foreach($types as $t)
                        @php
                            $isActive = $t->status === 'active';
                            $wastePayload = [
                                'id' => $t->id,
                                'name' => $t->name,
                                'category' => $t->category,
                                'price_per_kg' => (float) $t->price_per_kg,
                                'description' => $t->description ?? '',
                            ];
                        @endphp
                        <div class="p-4 space-y-3 {{ !$isActive ? 'bg-stone-50/70' : '' }}">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="font-bold text-stone-900">{{ $t->name }}</div>
                                    <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                        <span class="inline-block bg-stone-100 text-stone-700 border border-stone-200/80 px-2 py-0.5 rounded-md text-[11px] font-medium">
                                            {{ $t->category }}
                                        </span>
                                        @if($isActive)
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <div class="text-[11px] text-stone-500">Harga/kg</div>
                                    <div class="font-display font-extrabold text-emerald-700 tabular-nums text-sm">
                                        Rp {{ number_format($t->price_per_kg, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            @if($t->description)
                                <p class="text-xs text-stone-600 leading-relaxed break-words">{{ $t->description }}</p>
                            @endif

                            <div class="grid grid-cols-2 gap-2.5 pt-1">
                                <button
                                    type="button"
                                    data-edit-waste
                                    data-waste="{{ json_encode($wastePayload) }}"
                                    class="w-full py-2 px-3 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 text-xs font-semibold border border-emerald-200/80 tactile-press cursor-pointer"
                                >
                                    Edit
                                </button>
                                <button
                                    type="button"
                                    data-delete-waste
                                    data-waste-name="{{ $t->name }}"
                                    data-waste-status="{{ $t->status }}"
                                    data-delete-url="{{ route('admin.wastes.delete', $t->id) }}"
                                    class="w-full py-2 px-3 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-semibold border border-rose-200 hover:border-rose-600 tactile-press cursor-pointer"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- HTML5 <dialog> Delete / Deactivate Confirmation Modal --}}
    <dialog
        id="delete-waste-modal"
        aria-labelledby="delete-modal-title"
        class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-stone-200 bg-white p-0 text-stone-900 shadow-2xl"
    >
        <div class="p-5 sm:p-6">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <h3 id="delete-modal-title" class="font-display font-bold text-lg text-stone-900">
                        Hapus Jenis Sampah
                    </h3>
                </div>
                <button
                    type="button"
                    id="delete-modal-close"
                    aria-label="Tutup dialog"
                    class="p-1.5 rounded-lg text-stone-400 hover:text-stone-700 hover:bg-stone-100 transition-colors cursor-pointer shrink-0"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="bg-[#F5F4EE] border border-stone-200/80 rounded-xl p-4 mb-4">
                <div class="text-xs text-stone-500">Jenis sampah yang dipilih:</div>
                <div id="delete-modal-name" class="font-display font-bold text-base text-stone-900 mt-0.5">-</div>
            </div>

            <p class="text-xs text-stone-600 leading-relaxed mb-5">
                Jika jenis sampah ini sudah memiliki riwayat setoran nasabah, statusnya akan otomatis diubah menjadi <strong class="text-amber-800">Nonaktif (inactive)</strong> agar catatan transaksi tetap terjaga. Jika belum pernah digunakan, data akan dihapus permanen.
            </p>

            <form id="delete-modal-form" method="POST" action="" class="flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-end gap-2.5">
                @csrf
                @method('DELETE')
                <button
                    type="button"
                    id="delete-modal-cancel"
                    class="px-4 py-2.5 rounded-xl border border-stone-200 bg-white hover:bg-stone-50 text-stone-700 text-sm font-semibold tactile-press cursor-pointer"
                >
                    Batal
                </button>
                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold tactile-press cursor-pointer"
                >
                    Lanjutkan Hapus
                </button>
            </form>
        </div>
    </dialog>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formCard = document.getElementById('waste-form-card');
    const editIdInput = document.getElementById('edit_id');
    const editNameInput = document.getElementById('edit_name');
    const editCategoryInput = document.getElementById('edit_category');
    const editPriceInput = document.getElementById('edit_price');
    const editDescriptionInput = document.getElementById('edit_description');
    const formTitle = document.getElementById('form_title');
    const editBadge = document.getElementById('edit-mode-badge');
    const editLabel = document.getElementById('edit-mode-label');
    const resetBtn = document.getElementById('btn_reset');
    const submitBtn = document.getElementById('btn_submit');

    function enterEditMode(data) {
        if (!data) return;
        editIdInput.value = data.id || '';
        editNameInput.value = data.name || '';
        editCategoryInput.value = data.category || '';
        editPriceInput.value = data.price_per_kg !== undefined && data.price_per_kg !== null ? data.price_per_kg : '';
        editDescriptionInput.value = data.description || '';

        formCard.classList.remove('border-stone-200/90');
        formCard.classList.add('border-[#F59E0B]', 'ring-2', 'ring-[#F59E0B]/25');

        editLabel.textContent = 'Mode Edit: ' + (data.name || ('#' + data.id));
        editBadge.classList.remove('hidden');
        editBadge.classList.add('inline-flex');

        formTitle.textContent = 'Edit Jenis Sampah';
        submitBtn.textContent = 'Perbarui Data';
        submitBtn.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
        submitBtn.classList.add('bg-amber-600', 'hover:bg-amber-700');

        resetBtn.classList.remove('hidden');
        resetBtn.classList.add('inline-flex');

        formCard.scrollIntoView({ behavior: 'smooth', block: 'start' });
        editNameInput.focus();
    }

    function resetFormMode() {
        editIdInput.value = '';
        editNameInput.value = '';
        editCategoryInput.value = '';
        editPriceInput.value = '';
        editDescriptionInput.value = '';

        formCard.classList.remove('border-[#F59E0B]', 'ring-2', 'ring-[#F59E0B]/25');
        formCard.classList.add('border-stone-200/90');

        editBadge.classList.add('hidden');
        editBadge.classList.remove('inline-flex');
        editLabel.textContent = '';

        formTitle.textContent = 'Tambah Jenis Sampah';
        submitBtn.textContent = 'Simpan Data';
        submitBtn.classList.remove('bg-amber-600', 'hover:bg-amber-700');
        submitBtn.classList.add('bg-emerald-600', 'hover:bg-emerald-700');

        resetBtn.classList.add('hidden');
        resetBtn.classList.remove('inline-flex');
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', resetFormMode);
    }

    const deleteModal = document.getElementById('delete-waste-modal');
    const deleteModalForm = document.getElementById('delete-modal-form');
    const deleteModalName = document.getElementById('delete-modal-name');
    const deleteCancelBtn = document.getElementById('delete-modal-cancel');
    const deleteCloseBtn = document.getElementById('delete-modal-close');

    document.addEventListener('click', function (event) {
        const editBtn = event.target.closest('[data-edit-waste]');
        if (editBtn) {
            try {
                const payload = JSON.parse(editBtn.dataset.waste || '{}');
                enterEditMode(payload);
            } catch (err) {
                // Ignore malformed payload
            }
            return;
        }

        const deleteBtn = event.target.closest('[data-delete-waste]');
        if (deleteBtn && deleteModal) {
            deleteModalForm.action = deleteBtn.dataset.deleteUrl || '';
            deleteModalName.textContent = deleteBtn.dataset.wasteName || '-';
            deleteModal.showModal();
        }
    });

    if (deleteCancelBtn && deleteModal) {
        deleteCancelBtn.addEventListener('click', function () {
            deleteModal.close();
        });
    }

    if (deleteCloseBtn && deleteModal) {
        deleteCloseBtn.addEventListener('click', function () {
            deleteModal.close();
        });
    }

    if (deleteModal) {
        deleteModal.addEventListener('click', function (event) {
            if (event.target === deleteModal) {
                deleteModal.close();
            }
        });
    }
});
</script>
@endpush
