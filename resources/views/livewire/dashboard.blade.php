<div>
    {{-- TOP HEADER --}}
    <header class="px-5 pt-6 pb-4 bg-white dark:bg-slate-900 flex justify-between items-center sticky top-0 z-10 border-b border-slate-100 dark:border-slate-800">
        <div class="relative" x-data="{ openPeriod: false }">
            <p class="text-xs text-slate-400 font-medium">Periode Aktif</p>
            <button
                type="button"
                @click="openPeriod = !openPeriod"
                class="flex items-center gap-1.5 font-bold text-slate-800 dark:text-slate-100 text-base mt-0.5 cursor-pointer"
            >
                <span>{{ $this->periodLabel }}</span>
                <svg class="w-4 h-4 text-slate-500 transition-transform" :class="{ 'rotate-180': openPeriod }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div
                x-show="openPeriod"
                @click.outside="openPeriod = false"
                x-transition.opacity
                x-cloak
                class="absolute left-0 mt-2 w-52 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-800 p-2 z-30 flex items-center justify-between"
            >
                <button
                    type="button"
                    wire:click="previousMonth"
                    aria-label="Bulan Sebelumnya"
                    class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <span class="text-xs font-bold text-slate-800 dark:text-slate-100">{{ $this->periodLabel }}</span>
                <button
                    type="button"
                    wire:click="nextMonth"
                    aria-label="Bulan Berikutnya"
                    class="p-2 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

        <div class="relative" x-data="{ openWalletFilter: false }">
            <button
                type="button"
                @click="openWalletFilter = !openWalletFilter"
                class="text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-400 px-3 py-1.5 rounded-full border border-emerald-200 dark:border-emerald-800 flex items-center gap-1.5 cursor-pointer"
            >
                <span>{{ $this->selectedWalletName }}</span>
                <svg class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div
                x-show="openWalletFilter"
                @click.outside="openWalletFilter = false"
                x-transition.opacity
                x-cloak
                class="absolute right-0 mt-2 w-48 bg-white dark:bg-slate-900 rounded-2xl shadow-xl border border-slate-100 dark:border-slate-800 py-1.5 z-30"
            >
                <button
                    type="button"
                    wire:click="selectWallet(null)"
                    @click="openWalletFilter = false"
                    class="w-full text-left px-4 py-2 text-xs font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-between cursor-pointer {{ $selectedWalletId === null ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-300' }}"
                >
                    <span>Semua Dompet</span>
                    @if($selectedWalletId === null)
                        <span>✓</span>
                    @endif
                </button>
                @foreach($this->wallets as $wallet)
                    <button
                        type="button"
                        wire:click="selectWallet({{ $wallet->id }})"
                        @click="openWalletFilter = false"
                        class="w-full text-left px-4 py-2 text-xs font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 flex items-center justify-between cursor-pointer {{ $selectedWalletId === $wallet->id ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-300' }}"
                    >
                        <span class="truncate">{{ $wallet->name }}</span>
                        @if($selectedWalletId === $wallet->id)
                            <span>✓</span>
                        @endif
                    </button>
                @endforeach
            </div>
        </div>
    </header>

    {{-- MAIN CONTENT (SCROLLABLE) --}}
    <main class="flex-1 overflow-y-auto no-scrollbar px-5 pt-4 pb-28 space-y-5">

        {{-- HERO BALANCE CARD --}}
        <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-emerald-950 rounded-2xl p-5 text-white shadow-lg">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs text-slate-300 font-medium">
                        {{ $selectedWalletId ? 'Saldo ' . $this->selectedWalletName : 'Total Saldo Bersih' }}
                    </p>
                    <h1 class="text-2xl font-bold tracking-tight mt-1">
                        @if($hideBalance)
                            Rp ••••••••
                        @else
                            {{ ($this->netBalance < 0 ? '-' : '') . $this->formatRupiah($this->netBalance) }}
                        @endif
                    </h1>
                </div>
                <button
                    type="button"
                    wire:click="toggleHideBalance"
                    aria-label="Sembunyikan atau Tampilkan Saldo"
                    class="p-2 bg-white/10 rounded-xl hover:bg-white/20 transition cursor-pointer"
                >
                    @if($hideBalance)
                        <svg class="w-4 h-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    @else
                        <svg class="w-4 h-4 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    @endif
                </button>
            </div>

            <div class="grid grid-cols-2 gap-3 mt-5 pt-4 border-t border-white/10">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Pemasukan</p>
                        <p class="text-sm font-semibold text-emerald-400">
                            {{ $hideBalance ? '••••••••' : '+' . $this->formatRupiah($this->periodIncome) }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-rose-500/20 flex items-center justify-center text-rose-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                    </div>
                    <div>
                        <p class="text-[11px] text-slate-400">Pengeluaran</p>
                        <p class="text-sm font-semibold text-rose-400">
                            {{ $hideBalance ? '••••••••' : '-' . $this->formatRupiah($this->periodExpense) }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- BUDGET PROGRESS BAR --}}
        @php $budget = $this->budgetSummary; @endphp
        <div class="bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm">
            @if($budget)
                @php
                    $pct = $budget['percentage'];
                    $textColor = $pct >= 90 ? 'text-rose-600 dark:text-rose-400' : ($pct >= 75 ? 'text-amber-600 dark:text-amber-400' : 'text-emerald-600 dark:text-emerald-400');
                    $barColor = $pct >= 90 ? 'bg-rose-500' : ($pct >= 75 ? 'bg-amber-500' : 'bg-emerald-500');
                @endphp
                <div class="flex justify-between items-center text-xs mb-2">
                    <span class="font-semibold text-slate-700 dark:text-slate-200">Batas Anggaran Bulanan</span>
                    <span class="font-bold {{ $textColor }}">{{ $pct }}% terpakai</span>
                </div>
                <div class="w-full bg-slate-100 dark:bg-slate-800 h-2.5 rounded-full overflow-hidden">
                    <div class="{{ $barColor }} h-full rounded-full transition-all duration-300" style="width: {{ $budget['bar_width'] }}%"></div>
                </div>
                <p class="text-[11px] text-slate-400 mt-2">
                    @if($budget['remaining'] >= 0)
                        Sisa anggaran aman:
                        <strong class="text-slate-600 dark:text-slate-200">{{ $hideBalance ? 'Rp ••••••' : $this->formatRupiah($budget['remaining']) }}</strong>
                        @if($budget['days_left'] > 0)
                            untuk {{ $budget['days_left'] }} hari ke depan
                        @endif
                    @else
                        Melebihi anggaran sebesar
                        <strong class="text-rose-600 dark:text-rose-400">{{ $hideBalance ? 'Rp ••••••' : $this->formatRupiah(abs($budget['remaining'])) }}</strong>
                    @endif
                </p>
            @else
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-xs font-semibold text-slate-700 dark:text-slate-200">Batas Anggaran Bulanan</p>
                        <p class="text-[11px] text-slate-400 mt-0.5">Belum ada anggaran untuk {{ $this->periodLabel }}.</p>
                    </div>
                    <a href="{{ route('budgets') }}" wire:navigate class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:text-emerald-700">
                        Atur
                    </a>
                </div>
            @endif
        </div>

        {{-- HORIZONTAL WALLET LIST (SWIPEABLE) --}}
        <div>
            <div class="flex justify-between items-center mb-2.5">
                <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Dompet &amp; Rekening</h2>
                <a href="{{ route('wallets') }}" wire:navigate class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">Lihat Semua</a>
            </div>
            <div class="flex gap-3 overflow-x-auto no-scrollbar pb-1">
                @forelse($this->wallets as $wallet)
                    <button
                        type="button"
                        wire:click="selectWallet({{ $wallet->id }})"
                        class="min-w-[145px] text-left bg-white dark:bg-slate-900 p-3.5 rounded-2xl border shadow-sm transition cursor-pointer {{ $selectedWalletId === $wallet->id ? 'border-emerald-400 ring-2 ring-emerald-500/15' : 'border-slate-100 dark:border-slate-800' }}"
                    >
                        <span class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded {{ $this->walletBadgeClass($wallet->color) }}">
                            {{ $wallet->name }}
                        </span>
                        <p class="text-sm font-bold text-slate-800 dark:text-slate-100 mt-2">
                            {{ $hideBalance ? 'Rp ••••••' : ($wallet->balance < 0 ? '-' : '') . $this->formatRupiah($wallet->balance) }}
                        </p>
                        <p class="text-[11px] text-slate-400 mt-0.5 truncate">{{ $wallet->subtitle ?: ucfirst($wallet->type) }}</p>
                    </button>
                @empty
                    <div class="w-full bg-white dark:bg-slate-900 p-4 rounded-2xl border border-slate-100 dark:border-slate-800 text-center text-xs text-slate-400">
                        Belum ada dompet aktif.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- RECENT TRANSACTIONS --}}
        <div>
            <div class="flex justify-between items-center mb-2.5">
                <h2 class="text-sm font-bold text-slate-800 dark:text-slate-100">Transaksi Terakhir</h2>
                <a href="{{ route('transactions') }}" wire:navigate class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">Riwayat</a>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($this->recentTransactions as $tx)
                    <div class="p-3.5 flex items-center justify-between active:bg-slate-50 dark:active:bg-slate-800/60 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            @if($tx->type === 'transfer')
                                <div class="w-10 h-10 rounded-xl bg-blue-100 dark:bg-blue-950 text-blue-600 dark:text-blue-400 flex items-center justify-center font-bold text-sm shrink-0">
                                    🔄
                                </div>
                            @else
                                <div class="w-10 h-10 rounded-xl {{ $this->categoryIconClass($tx->category?->color) }} flex items-center justify-center font-bold text-sm shrink-0">
                                    {{ $tx->category?->icon ?? '💳' }}
                                </div>
                            @endif
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-slate-800 dark:text-slate-100 truncate">
                                    @if($tx->type === 'transfer')
                                        {{ $tx->note ?: ('Transfer ke ' . ($tx->toWallet?->name ?? 'Dompet')) }}
                                    @else
                                        {{ $tx->note ?: ($tx->category?->name ?? 'Transaksi') }}
                                    @endif
                                </p>
                                <p class="text-[11px] text-slate-400 truncate">
                                    {{ $this->formatRelativeDate($tx->transacted_at) }}
                                    •
                                    @if($tx->type === 'transfer')
                                        {{ $tx->wallet?->name }} → {{ $tx->toWallet?->name }}
                                    @else
                                        {{ $tx->wallet?->name }}
                                    @endif
                                </p>
                            </div>
                        </div>
                        <span class="text-sm font-bold shrink-0 ml-3 {{ $tx->type === 'income' ? 'text-emerald-600 dark:text-emerald-400' : ($tx->type === 'expense' ? 'text-rose-600 dark:text-rose-400' : 'text-slate-600 dark:text-slate-300') }}">
                            @if($hideBalance)
                                ••••••
                            @else
                                {{ $tx->type === 'income' ? '+' : ($tx->type === 'expense' ? '-' : '') }}{{ $this->formatRupiah($tx->amount) }}
                            @endif
                        </span>
                    </div>
                @empty
                    <div class="p-6 text-center">
                        <p class="text-sm font-semibold text-slate-600 dark:text-slate-300">Belum ada transaksi</p>
                        <p class="text-xs text-slate-400 mt-1">Tekan tombol <strong>+</strong> di bawah untuk mencatat transaksi pertama di periode ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </main>
</div>
