<div>
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800 flex justify-between items-center">
        <h1 class="font-bold text-slate-800 dark:text-slate-100 text-base">Anggaran Bulanan</h1>
        <div class="flex items-center gap-1 bg-slate-100 dark:bg-slate-800 rounded-full px-2 py-1">
            <button type="button" wire:click="previousMonth" class="p-1 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white cursor-pointer" aria-label="Bulan Sebelumnya">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>
            <span class="text-xs font-semibold text-slate-700 dark:text-slate-200 px-1">{{ $this->periodLabel }}</span>
            <button type="button" wire:click="nextMonth" class="p-1 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white cursor-pointer" aria-label="Bulan Berikutnya">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-5">
        {{-- Global Monthly Budget --}}
        @php $global = $this->globalBudgetSummary; @endphp
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-3">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Batas Pengeluaran Total</h2>
                    <p class="text-[11px] text-slate-400">
                        Terpakai {{ $this->formatRupiah($global['spent']) }}
                        @if($global['limit'] > 0)
                            dari {{ $this->formatRupiah($global['limit']) }}
                        @endif
                    </p>
                </div>
                @if($global['limit'] > 0)
                    <span class="text-xs font-bold {{ $global['percentage'] >= 90 ? 'text-rose-600 dark:text-rose-400' : ($global['percentage'] >= 75 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400') }}">
                        {{ $global['percentage'] }}%
                    </span>
                @endif
            </div>

            @if($global['limit'] > 0)
                <div class="w-full bg-slate-100 dark:bg-slate-800 h-2.5 rounded-full overflow-hidden">
                    <div class="{{ $global['percentage'] >= 90 ? 'bg-rose-500' : ($global['percentage'] >= 75 ? 'bg-amber-500' : 'bg-emerald-500') }} h-full rounded-full transition-all" style="width: {{ $global['bar_width'] }}%"></div>
                </div>
            @endif

            <form wire:submit="saveGlobalBudget" class="flex gap-2 pt-1">
                <input
                    type="text"
                    inputmode="numeric"
                    wire:model="globalAmount"
                    x-init="window.formatRupiahInput?.($el)"
                    @input="window.formatRupiahInput?.($el)"
                    placeholder="Contoh: 5.000.000"
                    class="flex-1 px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-sm font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                >
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl cursor-pointer">
                    Simpan
                </button>
            </form>
            @error('globalAmount') <p class="text-xs text-rose-500">{{ $message }}</p> @enderror
        </div>

        {{-- Add/Update Category Budget --}}
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-3">
            <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Anggaran Per Kategori</h2>
            <form wire:submit="saveCategoryBudget" class="space-y-2.5">
                <div class="grid grid-cols-2 gap-2">
                    <select wire:model="selectedCategoryId" class="p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
                        @foreach($this->expenseCategories as $category)
                            <option value="{{ $category->id }}">{{ $category->icon }} {{ $category->name }}</option>
                        @endforeach
                    </select>
                    <input
                        type="text"
                        inputmode="numeric"
                        wire:model="categoryAmount"
                        x-init="window.formatRupiahInput?.($el)"
                        @input="window.formatRupiahInput?.($el)"
                        placeholder="Nominal (Rp)"
                        class="p-2.5 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-semibold text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500"
                    >
                </div>
                @error('selectedCategoryId') <p class="text-xs text-rose-500">{{ $message }}</p> @enderror
                @error('categoryAmount') <p class="text-xs text-rose-500">{{ $message }}</p> @enderror
                <button type="submit" class="w-full py-2.5 bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white text-xs font-bold rounded-xl cursor-pointer">
                    Simpan Anggaran Kategori
                </button>
            </form>
        </div>

        {{-- List of Category Budgets --}}
        <div class="space-y-3">
            @forelse($this->categoryBudgets as $item)
                <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-2">
                    <div class="flex justify-between items-center">
                        <div class="flex items-center gap-2">
                            <span class="text-base">{{ $item['category_icon'] }}</span>
                            <div>
                                <p class="text-xs font-bold text-slate-800 dark:text-slate-100">{{ $item['category_name'] }}</p>
                                <p class="text-[11px] text-slate-400">
                                    {{ $this->formatRupiah($item['spent']) }} / {{ $this->formatRupiah($item['limit']) }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold {{ $item['percentage'] >= 90 ? 'text-rose-600 dark:text-rose-400' : ($item['percentage'] >= 75 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400') }}">
                                {{ $item['percentage'] }}%
                            </span>
                            <button
                                type="button"
                                wire:click="deleteBudget({{ $item['id'] }})"
                                aria-label="Hapus anggaran kategori"
                                class="text-slate-300 dark:text-slate-600 hover:text-rose-600 dark:hover:text-rose-400 cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="{{ $item['percentage'] >= 90 ? 'bg-rose-500' : ($item['percentage'] >= 75 ? 'bg-amber-500' : 'bg-emerald-500') }} h-full rounded-full" style="width: {{ $item['bar_width'] }}%"></div>
                    </div>
                </div>
            @empty
                <div class="bg-white dark:bg-slate-900 p-5 rounded-2xl border border-slate-100 dark:border-slate-800 text-center text-xs text-slate-400">
                    Belum ada anggaran per kategori untuk {{ $this->periodLabel }}.
                </div>
            @endforelse
        </div>
    </main>
</div>
