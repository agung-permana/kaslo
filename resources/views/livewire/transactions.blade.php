<div>
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800 space-y-3">
        <div class="flex justify-between items-center">
            <h1 class="font-bold text-slate-800 dark:text-slate-100 text-base">Riwayat Transaksi</h1>
            <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 rounded-full px-2 py-1">
                <button type="button" wire:click="previousMonth" class="p-1 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white cursor-pointer" aria-label="Bulan Sebelumnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 px-1">{{ $this->periodLabel }}</span>
                <button type="button" wire:click="nextMonth" class="p-1 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white cursor-pointer" aria-label="Bulan Berikutnya">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div class="flex gap-2">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari catatan atau kategori..."
                class="flex-1 px-3.5 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
            >
            <select wire:model.live="walletFilter" class="px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
                <option value="">Semua Dompet</option>
                @foreach($this->wallets as $wallet)
                    <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-4 gap-1.5 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl text-[11px] font-semibold">
            @foreach(['all' => 'Semua', 'expense' => 'Keluar', 'income' => 'Masuk', 'transfer' => 'Transfer'] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('typeFilter', '{{ $key }}')"
                    class="py-1.5 rounded-lg transition cursor-pointer {{ $typeFilter === $key ? 'bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 shadow-sm' : 'text-slate-500 dark:text-slate-400' }}"
                >
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-4">
        @forelse($this->groupedTransactions as $dateKey => $items)
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">{{ $this->formatDayHeader($dateKey) }}</p>
                <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach($items as $tx)
                        <div class="p-3.5 flex items-center justify-between gap-2">
                            <button type="button" wire:click="startEdit({{ $tx->id }})" class="flex items-center gap-3 min-w-0 flex-1 text-left cursor-pointer">
                                <div class="w-10 h-10 rounded-xl bg-slate-100 dark:bg-slate-800 flex items-center justify-center text-sm shrink-0">
                                    {{ $tx->type === 'transfer' ? '🔄' : ($tx->category?->icon ?? '💳') }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">
                                        @if($tx->type === 'transfer')
                                            {{ $tx->note ?: ('Transfer ke ' . ($tx->toWallet?->name ?? 'Dompet')) }}
                                        @else
                                            {{ $tx->note ?: ($tx->category?->name ?? 'Transaksi') }}
                                        @endif
                                    </p>
                                    <p class="text-[11px] text-slate-400 truncate">
                                        {{ $tx->transacted_at->format('H:i') }} •
                                        @if($tx->type === 'transfer')
                                            {{ $tx->wallet?->name }} → {{ $tx->toWallet?->name }}
                                        @else
                                            {{ $tx->wallet?->name }}
                                        @endif
                                    </p>
                                </div>
                            </button>

                            <div class="flex items-center gap-2 shrink-0">
                                <span class="text-sm font-bold {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : ($tx->type === 'expense' ? 'text-rose-600 dark:text-rose-400' : 'text-slate-600 dark:text-slate-300') }}">
                                    {{ $tx->type === 'income' ? '+' : ($tx->type === 'expense' ? '-' : '') }}{{ $this->formatRupiah($tx->amount) }}
                                </span>
                                <button
                                    type="button"
                                    wire:click="deleteTransaction({{ $tx->id }})"
                                    wire:confirm="Hapus transaksi ini? Saldo dompet akan disesuaikan otomatis."
                                    aria-label="Hapus transaksi"
                                    class="p-1.5 text-slate-300 dark:text-slate-600 hover:text-rose-600 dark:hover:text-rose-400 transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-slate-900 p-6 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm text-center">
                <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Tidak ada transaksi ditemukan</p>
                <p class="text-xs text-slate-400 mt-1">Ubah filter atau catat transaksi baru lewat tombol <strong>+</strong>.</p>
            </div>
        @endforelse
    </main>

    {{-- Modal Edit Transaksi --}}
    @if($editingId)
        <div class="fixed inset-0 bg-slate-900/50 z-30 flex items-end justify-center">
            <div class="fixed inset-0" wire:click="cancelEdit"></div>
            <div class="relative bg-white dark:bg-slate-900 w-full max-w-md rounded-t-3xl p-6 space-y-4 animate-slide-up z-10 border-t border-slate-100 dark:border-slate-800">
                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-base text-slate-800 dark:text-slate-100">Edit Transaksi</h3>
                    <button type="button" wire:click="cancelEdit" class="text-xs font-semibold text-slate-400 cursor-pointer">Batal</button>
                </div>

                <form wire:submit="updateTransaction" class="space-y-3.5">
                    <div>
                        <label class="text-xs text-slate-400">Nominal (Rp)</label>
                        <input
                            type="text"
                            inputmode="numeric"
                            wire:model="editAmount"
                            x-init="window.formatRupiahInput?.($el)"
                            @input="window.formatRupiahInput?.($el)"
                            class="w-full text-2xl font-bold text-slate-800 dark:text-slate-100 bg-transparent border-b-2 border-emerald-500 py-1.5 focus:outline-none"
                        >
                        @error('editAmount') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    @if($editType === 'transfer')
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs text-slate-400">Dari Dompet</label>
                                <select wire:model="editWalletId" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100">
                                    @foreach($this->wallets as $wallet)
                                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-xs text-slate-400">Ke Dompet</label>
                                <select wire:model="editToWalletId" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100">
                                    @foreach($this->wallets as $wallet)
                                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs text-slate-400">Kategori</label>
                                <select wire:model="editCategoryId" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100">
                                    @foreach($this->editCategories as $category)
                                        <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="text-xs text-slate-400">Sumber Dana</label>
                                <select wire:model="editWalletId" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100">
                                    @foreach($this->wallets as $wallet)
                                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-slate-400">Catatan</label>
                            <input type="text" wire:model="editNote" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100">
                        </div>
                        <div>
                            <label class="text-xs text-slate-400">Tanggal &amp; Waktu</label>
                            <input type="datetime-local" wire:model="editTransactedAt" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100">
                        </div>
                    </div>

                    <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm cursor-pointer">
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
