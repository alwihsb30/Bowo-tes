@extends('layouts.user', ['title' => 'Profil & Pengaturan — BOWO'])

@section('content')

    {{-- Concise 1-Row Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-stone-900">Profil &amp; Pengaturan</h1>
        <div class="text-xs sm:text-sm font-medium text-stone-500 tabular-nums">
            {{ number_format((int) $verified_count, 0, ',', '.') }} setoran terverifikasi &middot; {{ number_format((float) $total_weight, 2, ',', '.') }} kg
        </div>
    </div>

    <form method="POST" action="{{ route('user.profil.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Top Section: Avatar & Instant Upload Preview --}}
        <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-5 sm:p-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="relative w-20 h-20 rounded-2xl overflow-hidden bg-[#062C1E] ring-2 ring-emerald-500/20 flex items-center justify-center shrink-0">
                    @if($user->avatar_url)
                        <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover transition-all duration-200">
                        <div id="initial-placeholder" class="hidden w-full h-full flex items-center justify-center bg-[#062C1E] text-[#34D399] font-display text-2xl font-bold select-none">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @else
                        <div id="initial-placeholder" class="w-full h-full flex items-center justify-center bg-[#062C1E] text-[#34D399] font-display text-2xl font-bold select-none">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <img id="avatar-preview" src="" alt="Preview Foto" class="hidden w-full h-full object-cover transition-all duration-200">
                    @endif
                </div>

                <div class="min-w-0 flex-1 space-y-2.5">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-display font-bold text-base sm:text-lg text-stone-900 truncate">{{ $user->name }}</span>
                        <span class="text-xs font-mono text-stone-500 bg-stone-100 px-2 py-0.5 rounded-md">{{ '@' . $user->username }}</span>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <label for="avatar"
                               class="cursor-pointer inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-4 py-2 rounded-xl text-xs sm:text-sm active:scale-[0.98] tactile-press transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Pilih Foto Baru</span>
                        </label>
                        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp,image/gif" class="sr-only">

                        @if($user->avatar)
                            <button type="button"
                                    id="btn-remove-avatar"
                                    class="inline-flex items-center gap-1.5 bg-white border border-rose-200 text-rose-600 hover:bg-rose-50 font-semibold px-3.5 py-2 rounded-xl text-xs sm:text-sm tactile-press transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                <span id="remove-text">Hapus Foto</span>
                            </button>
                            <input type="checkbox" name="remove_avatar" value="1" id="remove_avatar_checkbox" class="sr-only">
                        @endif
                    </div>

                    <p id="file-name-info" class="text-xs text-stone-500">
                        Format: JPG, JPEG, PNG, WEBP, atau GIF. Maksimal 2MB.
                    </p>
                    <p id="avatar-error" class="hidden text-xs font-semibold text-rose-600" role="alert"></p>
                </div>
            </div>
        </section>

        {{-- 2-Column Settings Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

            {{-- Left Card: Informasi Pribadi --}}
            <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-5 sm:p-6 space-y-4">
                <h2 class="font-display text-base sm:text-lg font-bold text-stone-900 pb-3 border-b border-stone-100">
                    Informasi Pribadi
                </h2>

                <div>
                    <label for="name" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                        Nama Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm font-medium text-stone-900 transition-colors">
                </div>

                <div>
                    <label for="username_display" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                        Username
                    </label>
                    <input type="text" id="username_display" value="{{ $user->username }}" disabled
                           class="w-full px-3.5 py-2.5 border border-stone-200 rounded-xl bg-stone-50 text-stone-500 text-sm cursor-not-allowed font-mono">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm font-medium text-stone-900 transition-colors">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Telepon / WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required
                               class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm font-medium text-stone-900 tabular-nums transition-colors">
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                        Alamat Lengkap <span class="text-rose-500">*</span>
                    </label>
                    <textarea id="address" name="address" rows="3" required
                              class="w-full px-3.5 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm font-medium text-stone-900 leading-relaxed transition-colors">{{ old('address', $user->address) }}</textarea>
                </div>
            </section>

            {{-- Right Card: Keamanan & Password Baru --}}
            <section class="bg-white border border-stone-200/90 rounded-2xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] p-5 sm:p-6 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="pb-3 border-b border-stone-100">
                        <h2 class="font-display text-base sm:text-lg font-bold text-stone-900">Keamanan &amp; Password Baru</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Kosongkan kolom di bawah jika tidak ingin mengganti password.</p>
                    </div>

                    <div data-password-group>
                        <label for="password" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Password Baru
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 6 karakter"
                                   class="w-full pl-3.5 pr-11 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm text-stone-900 transition-colors">
                            <button type="button"
                                    data-toggle-password="password"
                                    aria-label="Lihat kata sandi"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-stone-400 hover:text-stone-700 cursor-pointer">
                                <svg data-eye-open class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg data-eye-closed class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div data-password-group>
                        <label for="password_confirmation" class="block text-xs sm:text-sm font-semibold text-stone-700 mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi password baru"
                                   class="w-full pl-3.5 pr-11 py-2.5 bg-white border border-stone-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-600 text-sm text-stone-900 transition-colors">
                            <button type="button"
                                    data-toggle-password="password_confirmation"
                                    aria-label="Lihat kata sandi"
                                    aria-pressed="false"
                                    class="absolute inset-y-0 right-0 px-3 flex items-center text-stone-400 hover:text-stone-700 cursor-pointer">
                                <svg data-eye-open class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg data-eye-closed class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-stone-100">
                    <button type="submit"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-semibold py-3 px-5 rounded-xl active:scale-[0.98] tactile-press transition-all duration-200 text-sm inline-flex items-center justify-center gap-2 cursor-pointer shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </section>

        </div>
    </form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('avatar');
    const preview = document.getElementById('avatar-preview');
    const placeholder = document.getElementById('initial-placeholder');
    const fileNameInfo = document.getElementById('file-name-info');
    const avatarError = document.getElementById('avatar-error');
    const removeBtn = document.getElementById('btn-remove-avatar');
    const removeCheckbox = document.getElementById('remove_avatar_checkbox');
    const removeText = document.getElementById('remove-text');

    const defaultInfoText = 'Format: JPG, JPEG, PNG, WEBP, atau GIF. Maksimal 2MB.';
    const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp', 'image/gif'];

    function showError(msg) {
        if (!avatarError) return;
        avatarError.textContent = msg;
        avatarError.classList.remove('hidden');
    }

    function clearError() {
        if (!avatarError) return;
        avatarError.textContent = '';
        avatarError.classList.add('hidden');
    }

    if (fileInput) {
        fileInput.addEventListener('change', function (event) {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            if (!allowedTypes.includes(file.type)) {
                showError('Format file tidak didukung. Gunakan JPG, PNG, WEBP, atau GIF.');
                event.target.value = '';
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                showError('Ukuran file foto melebihi batas maksimal 2MB.');
                event.target.value = '';
                return;
            }

            clearError();

            const reader = new FileReader();
            reader.onload = function (e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden', 'opacity-30', 'grayscale');
                }
                if (placeholder) {
                    placeholder.classList.add('hidden');
                }
                if (fileNameInfo) {
                    fileNameInfo.className = 'text-xs font-semibold text-emerald-700';
                    fileNameInfo.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB) siap diunggah.';
                }
                if (removeCheckbox) {
                    removeCheckbox.checked = false;
                }
                if (removeText) {
                    removeText.textContent = 'Hapus Foto';
                }
            };
            reader.readAsDataURL(file);
        });
    }

    if (removeBtn && removeCheckbox) {
        removeBtn.addEventListener('click', function () {
            removeCheckbox.checked = !removeCheckbox.checked;
            clearError();

            if (removeCheckbox.checked) {
                if (fileInput) fileInput.value = '';
                if (removeText) removeText.textContent = 'Batal Hapus';
                if (preview) preview.classList.add('opacity-30', 'grayscale');
                if (fileNameInfo) {
                    fileNameInfo.className = 'text-xs font-semibold text-rose-600';
                    fileNameInfo.textContent = 'Foto profil akan dihapus saat perubahan disimpan.';
                }
            } else {
                if (removeText) removeText.textContent = 'Hapus Foto';
                if (preview) preview.classList.remove('opacity-30', 'grayscale');
                if (fileNameInfo) {
                    fileNameInfo.className = 'text-xs text-stone-500';
                    fileNameInfo.textContent = defaultInfoText;
                }
            }
        });
    }
});
</script>
@endpush
