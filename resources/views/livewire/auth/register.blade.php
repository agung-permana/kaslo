<div class="flex-1 flex flex-col justify-center">
    <div class="mb-8">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-900 to-emerald-800 flex items-center justify-center shadow-lg shadow-emerald-600/20 mb-4">
            <svg class="w-6 h-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100 tracking-tight">Buat Akun Kaslo</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Mulai kelola dompet, anggaran, dan pengeluaran Anda.</p>
    </div>

    <form wire:submit="register" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-4">
        <div>
            <label for="name" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
            <input
                id="name"
                type="text"
                wire:model="name"
                autocomplete="name"
                placeholder="Agung"
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                required
            >
            @error('name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Email</label>
            <input
                id="email"
                type="email"
                wire:model="email"
                autocomplete="email"
                placeholder="nama@email.com"
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                required
            >
            @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kata Sandi</label>
            <input
                id="password"
                type="password"
                wire:model="password"
                autocomplete="new-password"
                placeholder="Minimal 8 karakter"
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                required
            >
            @error('password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Ulangi Kata Sandi</label>
            <input
                id="password_confirmation"
                type="password"
                wire:model="password_confirmation"
                autocomplete="new-password"
                placeholder="••••••••"
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                required
            >
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/20 transition cursor-pointer disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="register">Daftar & Mulai</span>
            <span wire:loading wire:target="register">Membuat akun...</span>
        </button>
    </form>

    <p class="text-center text-xs text-slate-500 mt-6">
        Sudah punya akun?
        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-emerald-600 hover:text-emerald-700">Masuk</a>
    </p>
</div>
