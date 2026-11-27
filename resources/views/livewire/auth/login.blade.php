<div class="flex-1 flex flex-col justify-center">
    <div class="mb-8">
        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-slate-900 to-emerald-800 flex items-center justify-center shadow-lg shadow-emerald-600/20 mb-4">
            <svg class="w-6 h-6 text-emerald-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
            </svg>
        </div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100 tracking-tight">Masuk ke Kaslo</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Catat arus kas pribadi Anda dalam hitungan detik.</p>
    </div>

    <form wire:submit="authenticate" class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-4">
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
                autocomplete="current-password"
                placeholder="••••••••"
                class="w-full px-3.5 py-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20"
                required
            >
            @error('password') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <label class="flex items-center gap-2 text-xs text-slate-600 dark:text-slate-300 cursor-pointer">
            <input type="checkbox" wire:model="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            <span>Ingat saya di perangkat ini</span>
        </label>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-lg shadow-emerald-600/20 transition cursor-pointer disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="authenticate">Masuk</span>
            <span wire:loading wire:target="authenticate">Memproses...</span>
        </button>
    </form>

    @if(app()->isLocal())
        <div class="mt-4 p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800">
            <span class="font-semibold">Akun Demo:</span> <code>demo@kaslo.test</code> / <code>password</code>
        </div>
    @endif

    <p class="text-center text-xs text-slate-500 mt-6">
        Belum punya akun?
        <a href="{{ route('register') }}" wire:navigate class="font-semibold text-emerald-600 hover:text-emerald-700">Daftar sekarang</a>
    </p>
</div>
