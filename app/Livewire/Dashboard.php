<?php

namespace App\Livewire;

use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Beranda — Kaslo')]
class Dashboard extends Component
{
    public int $month;

    public int $year;

    public ?int $selectedWalletId = null;

    public bool $hideBalance = false;

    private const INDONESIAN_MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function mount(): void
    {
        $now = now();
        $this->month = (int) $now->month;
        $this->year = (int) $now->year;
        $this->hideBalance = (bool) auth()->user()->hide_balance;
    }

    #[On('transaction-saved')]
    public function refreshDashboard(): void
    {
        unset(
            $this->wallets,
            $this->netBalance,
            $this->periodIncome,
            $this->periodExpense,
            $this->budgetSummary,
            $this->recentTransactions
        );
    }

    public function previousMonth(): void
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->month = (int) $date->month;
        $this->year = (int) $date->year;
    }

    public function nextMonth(): void
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->month = (int) $date->month;
        $this->year = (int) $date->year;
    }

    public function selectWallet(?int $walletId): void
    {
        $this->selectedWalletId = $this->selectedWalletId === $walletId ? null : $walletId;
    }

    public function toggleHideBalance(): void
    {
        $this->hideBalance = ! $this->hideBalance;
        auth()->user()->update(['hide_balance' => $this->hideBalance]);
    }

    #[Computed]
    public function periodLabel(): string
    {
        return (self::INDONESIAN_MONTHS[$this->month] ?? 'Bulan').' '.$this->year;
    }

    #[Computed]
    public function wallets(): Collection
    {
        return auth()->user()
            ->wallets()
            ->active()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function selectedWalletName(): string
    {
        if (! $this->selectedWalletId) {
            return 'Semua Dompet';
        }

        return $this->wallets->firstWhere('id', $this->selectedWalletId)?->name ?? 'Semua Dompet';
    }

    #[Computed]
    public function netBalance(): int
    {
        if ($this->selectedWalletId) {
            return (int) ($this->wallets->firstWhere('id', $this->selectedWalletId)?->balance ?? 0);
        }

        return (int) $this->wallets->sum('balance');
    }

    #[Computed]
    public function periodIncome(): int
    {
        [$start, $end] = $this->periodBounds();

        return (int) auth()->user()
            ->transactions()
            ->where('type', 'income')
            ->whereBetween('transacted_at', [$start, $end])
            ->when($this->selectedWalletId, fn ($q) => $q->where('wallet_id', $this->selectedWalletId))
            ->sum('amount');
    }

    #[Computed]
    public function periodExpense(): int
    {
        [$start, $end] = $this->periodBounds();

        return (int) auth()->user()
            ->transactions()
            ->where('type', 'expense')
            ->whereBetween('transacted_at', [$start, $end])
            ->when($this->selectedWalletId, fn ($q) => $q->where('wallet_id', $this->selectedWalletId))
            ->sum('amount');
    }

    #[Computed]
    public function budgetSummary(): ?array
    {
        $budget = Budget::query()
            ->where('user_id', auth()->id())
            ->whereNull('category_id')
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->first();

        if (! $budget || $budget->amount <= 0) {
            return null;
        }

        [$start, $end] = $this->periodBounds();
        $spent = (int) auth()->user()
            ->transactions()
            ->where('type', 'expense')
            ->whereBetween('transacted_at', [$start, $end])
            ->sum('amount');

        $percentage = (int) round(($spent / $budget->amount) * 100);
        $remaining = $budget->amount - $spent;

        $now = now();
        $daysLeft = 0;
        if ($this->year === (int) $now->year && $this->month === (int) $now->month) {
            $daysLeft = max(1, $now->daysInMonth - $now->day + 1);
        }

        return [
            'limit' => (int) $budget->amount,
            'spent' => $spent,
            'remaining' => $remaining,
            'percentage' => $percentage,
            'bar_width' => min(100, max(0, $percentage)),
            'days_left' => $daysLeft,
        ];
    }

    #[Computed]
    public function recentTransactions(): Collection
    {
        [$start, $end] = $this->periodBounds();

        return auth()->user()
            ->transactions()
            ->with(['category', 'wallet', 'toWallet'])
            ->whereBetween('transacted_at', [$start, $end])
            ->when($this->selectedWalletId, function ($query) {
                $walletId = $this->selectedWalletId;
                $query->where(function ($sub) use ($walletId) {
                    $sub->where('wallet_id', $walletId)
                        ->orWhere('to_wallet_id', $walletId);
                });
            })
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    public function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format(abs($amount), 0, ',', '.');
    }

    public function formatRelativeDate(Carbon $date): string
    {
        if ($date->isToday()) {
            return 'Hari ini, '.$date->format('H:i');
        }

        if ($date->isYesterday()) {
            return 'Kemarin, '.$date->format('H:i');
        }

        $shortMonth = substr(self::INDONESIAN_MONTHS[(int) $date->month] ?? '', 0, 3);

        return $date->format('d').' '.$shortMonth.' '.$date->format('Y');
    }

    public function walletBadgeClass(string $color): string
    {
        return match ($color) {
            'blue' => 'text-blue-600 bg-blue-50',
            'amber' => 'text-amber-600 bg-amber-50',
            'rose' => 'text-rose-600 bg-rose-50',
            'violet' => 'text-violet-600 bg-violet-50',
            'slate' => 'text-slate-600 bg-slate-100',
            default => 'text-emerald-600 bg-emerald-50',
        };
    }

    public function categoryIconClass(?string $color): string
    {
        return match ($color) {
            'orange' => 'bg-orange-100 text-orange-600',
            'blue' => 'bg-blue-100 text-blue-600',
            'violet' => 'bg-violet-100 text-violet-600',
            'amber' => 'bg-amber-100 text-amber-600',
            'rose' => 'bg-rose-100 text-rose-600',
            'teal' => 'bg-teal-100 text-teal-600',
            'emerald' => 'bg-emerald-100 text-emerald-600',
            default => 'bg-slate-100 text-slate-600',
        };
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function periodBounds(): array
    {
        $start = Carbon::create($this->year, $this->month, 1)->startOfMonth();

        return [$start, $start->copy()->endOfMonth()];
    }

    public function render()
    {
        return view('livewire.dashboard');
    }
}
