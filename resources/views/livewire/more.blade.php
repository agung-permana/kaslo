<div>
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800">
        <h1 class="font-bold text-slate-800 dark:text-slate-100 text-base">Lainnya</h1>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-5">
        <a href="{{ route('profile') }}" wire:navigate class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm flex items-center justify-between gap-3 hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-11 h-11 rounded-2xl bg-emerald-100 dark:bg-emerald-950 text-emerald-700 dark:text-emerald-400 font-bold flex items-center justify-center text-base shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-slate-800 dark:text-slate-100 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 shrink-0">Edit Profil</span>
        </a>

        {{-- Toggle Dark Mode --}}
        <div
            x-data="{
                dark: document.documentElement.classList.contains('dark'),
                toggle() {
                    this.dark = !this.dark;
                    document.documentElement.classList.toggle('dark', this.dark);
                    localStorage.setItem('kaslo_theme', this.dark ? 'dark' : 'light');
                }
            }"
            class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm flex items-center justify-between"
        >
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-300 flex items-center justify-center text-base">
                    <span x-show="!dark">☀️</span>
                    <span x-show="dark" x-cloak>🌙</span>
                </span>
                <div>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Mode Gelap (Dark Mode)</p>
                    <p class="text-[11px] text-slate-400">Sesuaikan tampilan aplikasi</p>
                </div>
            </div>
            <button
                type="button"
                @click="toggle()"
                role="switch"
                :aria-checked="dark"
                class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 focus:outline-none"
                :class="dark ? 'bg-emerald-600' : 'bg-slate-200'"
            >
                <span
                    class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition duration-200"
                    :class="dark ? 'translate-x-5' : 'translate-x-0'"
                ></span>
            </button>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm divide-y divide-slate-100 dark:divide-slate-800">
            <a href="{{ route('profile') }}" wire:navigate class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-base">🔐</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Profil &amp; Kata Sandi</p>
                        <p class="text-[11px] text-slate-400">Ubah nama, email, dan kata sandi</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ route('wallets') }}" wire:navigate class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 flex items-center justify-center text-base">💳</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Dompet &amp; Rekening</p>
                        <p class="text-[11px] text-slate-400">Tambah, edit, atau arsipkan dompet</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ route('categories') }}" wire:navigate class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-orange-50 dark:bg-orange-950/60 text-orange-600 dark:text-orange-400 flex items-center justify-center text-base">🏷️</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Kategori Transaksi</p>
                        <p class="text-[11px] text-slate-400">Atur ikon dan kategori pemasukan/pengeluaran</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ route('transactions') }}" wire:navigate class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-base">🧾</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Riwayat Transaksi</p>
                        <p class="text-[11px] text-slate-400">Cari, filter, ubah, atau hapus transaksi</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ route('transactions.export') }}" class="p-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-800/60 transition">
                <div class="flex items-center gap-3">
                    <span class="w-9 h-9 rounded-xl bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 flex items-center justify-center text-base">📥</span>
                    <div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">Export Data (CSV)</p>
                        <p class="text-[11px] text-slate-400">Unduh seluruh catatan transaksi untuk Excel</p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            </a>
        </div>

        <button
            type="button"
            wire:click="logout"
            class="w-full py-3 bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-100 dark:hover:bg-rose-950/70 text-rose-600 dark:text-rose-400 font-semibold text-sm rounded-2xl border border-rose-200 dark:border-rose-900/60 transition cursor-pointer"
        >
            Keluar dari Akun
        </button>
    </main>
</div>
