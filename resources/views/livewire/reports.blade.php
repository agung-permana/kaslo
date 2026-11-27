<div>
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800 space-y-3">
        <div class="flex justify-between items-center">
            <h1 class="font-bold text-slate-800 dark:text-slate-100 text-base">Laporan Keuangan</h1>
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

        <select wire:model.live="walletFilter" class="w-full px-3 py-2 bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl text-xs font-medium text-slate-800 dark:text-slate-100 focus:outline-none focus:border-emerald-500">
            <option value="">Semua Dompet</option>
            @foreach($this->wallets as $wallet)
                <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
            @endforeach
        </select>
    </header>

    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-5">
        @php $sum = $this->summary; @endphp
        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 rounded-2xl p-5 text-white shadow-lg space-y-4">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-xs text-slate-300">Arus Kas Bersih</p>
                    <p class="text-2xl font-bold mt-0.5 {{ $sum['net'] >= 0 ? 'text-emerald-400' : 'text-rose-400' }}">
                        {{ $sum['net'] >= 0 ? '+' : '-' }}{{ $this->formatRupiah($sum['net']) }}
                    </p>
                </div>
                <span class="text-xs font-semibold bg-white/10 px-3 py-1 rounded-full">
                    Tabungan {{ $sum['savings_rate'] }}%
                </span>
            </div>

            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-white/10 text-xs">
                <div>
                    <p class="text-slate-400">Total Pemasukan</p>
                    <p class="text-sm font-bold text-emerald-400 mt-0.5">+{{ $this->formatRupiah($sum['income']) }}</p>
                </div>
                <div>
                    <p class="text-slate-400">Total Pengeluaran</p>
                    <p class="text-sm font-bold text-rose-400 mt-0.5">-{{ $this->formatRupiah($sum['expense']) }}</p>
                </div>
            </div>
        </div>

        {{-- Pengeluaran per Kategori --}}
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-3">
            <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pengeluaran per Kategori</h2>
            @forelse($this->expenseBreakdown as $row)
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $row['icon'] }} {{ $row['name'] }} <span class="text-slate-400 font-normal">({{ $row['count'] }}x)</span></span>
                        <span class="font-bold text-rose-600 dark:text-rose-400">{{ $this->formatRupiah($row['amount']) }} · {{ $row['percentage'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-rose-500 h-full rounded-full" style="width: {{ $row['percentage'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-3">Belum ada pengeluaran di periode ini.</p>
            @endforelse
        </div>

        {{-- Pemasukan per Kategori --}}
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm space-y-3">
            <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Pemasukan per Kategori</h2>
            @forelse($this->incomeBreakdown as $row)
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $row['icon'] }} {{ $row['name'] }} <span class="text-slate-400 font-normal">({{ $row['count'] }}x)</span></span>
                        <span class="font-bold text-emerald-600 dark:text-emerald-400">{{ $this->formatRupiah($row['amount']) }} · {{ $row['percentage'] }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 dark:bg-slate-800 h-2 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $row['percentage'] }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-3">Belum ada pemasukan di periode ini.</p>
            @endforelse
        </div>
    </main>
</div>
