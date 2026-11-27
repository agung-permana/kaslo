<div>
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800 flex items-center gap-3">
        <a href="{{ route('more') }}" wire:navigate class="p-1.5 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white" aria-label="Kembali">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="font-bold text-slate-800 dark:text-slate-100 text-base">Profil &amp; Kata Sandi</h1>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-5">
        {{-- Edit Profil --}}
        <form wire:submit="updateProfile" class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Informasi Profil</h2>
                <p class="text-[11px] text-slate-400 mt-0.5">Perbarui nama tampilan dan alamat email akun Anda.</p>
            </div>

            <div>
                <label for="profile-name" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                <input
                    id="profile-name"
                    type="text"
                    wire:model="name"
                    class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                    required
                >
                @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="profile-email" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Email</label>
                <input
                    id="profile-email"
                    type="email"
                    wire:model="email"
                    class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                    required
                >
                @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition cursor-pointer disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="updateProfile">Simpan Profil</span>
                <span wire:loading wire:target="updateProfile">Menyimpan...</span>
            </button>
        </form>

        {{-- Ganti Kata Sandi --}}
        <form wire:submit="updatePassword" class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-4">
            <div>
                <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Ganti Kata Sandi</h2>
                <p class="text-[11px] text-slate-400 mt-0.5">Gunakan minimal 8 karakter untuk menjaga keamanan akun.</p>
            </div>

            <div>
                <label for="current-password" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kata Sandi Saat Ini</label>
                <input
                    id="current-password"
                    type="password"
                    wire:model="current_password"
                    autocomplete="current-password"
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                    required
                >
                @error('current_password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="new-password" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kata Sandi Baru</label>
                <input
                    id="new-password"
                    type="password"
                    wire:model="password"
                    autocomplete="new-password"
                    placeholder="Minimal 8 karakter"
                    class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                    required
                >
                @error('password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="confirm-password" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Konfirmasi Kata Sandi Baru</label>
                <input
                    id="confirm-password"
                    type="password"
                    wire:model="password_confirmation"
                    autocomplete="new-password"
                    placeholder="••••••••"
                    class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                    required
                >
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="w-full py-2.5 bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white text-xs font-bold rounded-xl transition cursor-pointer disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="updatePassword">Ubah Kata Sandi</span>
                <span wire:loading wire:target="updatePassword">Memperbarui...</span>
            </button>
        </form>
    </main>
</div>
