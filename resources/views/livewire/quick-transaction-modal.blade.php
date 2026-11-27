<div>
    @if($isOpen)
        <div
            class="fixed inset-0 bg-slate-900/50 z-30 flex items-end justify-center"
            x-data
            @keydown.escape.window="$wire.close()"
        >
            <div class="fixed inset-0" wire:click="close"></div>

            <div class="relative bg-white dark:bg-slate-900 w-full max-w-md rounded-t-3xl p-6 space-y-4 animate-slide-up z-10 max-h-[92vh] overflow-y-auto no-scrollbar border-t border-slate-100 dark:border-slate-800">
                <div class="w-12 h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full mx-auto mb-1"></div>

                <div class="flex justify-between items-center">
                    <h3 class="font-bold text-base text-slate-800 dark:text-slate-100">Catat Transaksi Baru</h3>
                    <button type="button" wire:click="close" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 text-sm font-semibold cursor-pointer">
                        Tutup
                    </button>
                </div>

                {{-- Tab Tipe Transaksi --}}
                <div class="grid grid-cols-3 gap-2 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl text-xs font-semibold">
                    <button
                        type="button"
                        wire:click="setType('expense')"
                        class="py-2 rounded-lg transition cursor-pointer {{ $type === 'expense' ? 'bg-white dark:bg-slate-900 text-rose-600 dark:text-rose-400 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700' }}"
                    >
                        Pengeluaran
                    </button>
                    <button
                        type="button"
                        wire:click="setType('income')"
                        class="py-2 rounded-lg transition cursor-pointer {{ $type === 'income' ? 'bg-white dark:bg-slate-900 text-emerald-600 dark:text-emerald-400 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700' }}"
                    >
                        Pemasukan
                    </button>
                    <button
                        type="button"
                        wire:click="setType('transfer')"
                        class="py-2 rounded-lg transition cursor-pointer {{ $type === 'transfer' ? 'bg-white dark:bg-slate-900 text-blue-600 dark:text-blue-400 shadow-sm' : 'text-slate-500 dark:text-slate-400 hover:text-slate-700' }}"
                    >
                        Transfer
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4">
                    {{-- Input Nominal Besar --}}
                    <div>
                        <label for="qt-amount" class="text-xs text-slate-400 font-medium">Nominal (Rp)</label>
                        <input
                            id="qt-amount"
                            type="text"
                            inputmode="numeric"
                            wire:model="amount"
                            x-init="window.formatRupiahInput?.($el)"
                            @input="window.formatRupiahInput?.($el)"
                            placeholder="0"
                            autofocus
                            class="w-full text-3xl font-bold text-slate-800 dark:text-slate-100 border-b-2 border-emerald-500 py-2 focus:outline-none bg-transparent"
                        >
                        @error('amount') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    @if($type === 'transfer')
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="qt-wallet-from" class="text-xs text-slate-400 font-medium">Dari Dompet</label>
                                <select id="qt-wallet-from" wire:model="wallet_id" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
                                    @foreach($this->wallets as $wallet)
                                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                    @endforeach
                                </select>
                                @error('wallet_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="qt-wallet-to" class="text-xs text-slate-400 font-medium">Ke Dompet</label>
                                <select id="qt-wallet-to" wire:model="to_wallet_id" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
                                    @foreach($this->wallets as $wallet)
                                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                    @endforeach
                                </select>
                                @error('to_wallet_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="qt-category" class="text-xs text-slate-400 font-medium">Kategori</label>
                                <select id="qt-category" wire:model="category_id" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
                                    @foreach($this->categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                                    @endforeach
                                </select>
                                @error('category_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="qt-wallet" class="text-xs text-slate-400 font-medium">Sumber Dana</label>
                                <select id="qt-wallet" wire:model="wallet_id" class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
                                    @foreach($this->wallets as $wallet)
                                        <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                                    @endforeach
                                </select>
                                @error('wallet_id') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label for="qt-note" class="text-xs text-slate-400 font-medium">Catatan (Opsional)</label>
                            <input
                                id="qt-note"
                                type="text"
                                wire:model="note"
                                placeholder="Contoh: Nasi padang siang"
                                class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                            >
                        </div>
                        <div>
                            <label for="qt-date" class="text-xs text-slate-400 font-medium">Tanggal &amp; Waktu</label>
                            <input
                                id="qt-date"
                                type="datetime-local"
                                wire:model="transacted_at"
                                class="w-full mt-1 p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 active:scale-[0.99] text-white font-bold rounded-xl shadow-lg shadow-emerald-600/20 transition cursor-pointer disabled:opacity-60"
                    >
                        <span wire:loading.remove wire:target="save">Simpan Transaksi</span>
                        <span wire:loading wire:target="save">Menyimpan...</span>
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
