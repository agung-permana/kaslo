<?php

namespace App\Livewire;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Laporan — Kaslo')]
class Reports extends Component
{
    public int $month;

    public int $year;

    public ?int $walletFilter = null;

    private const INDONESIAN_MONTHS = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function mount(): void
    {
        $now = now();
        $this->month = (int) $now->month;
        $this->year = (int) $now->year;
    }

    #[On('transaction-saved')]
    public function refreshReports(): void
    {
        unset($this->summary, $this->expenseBreakdown, $this->incomeBreakdown);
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

    #[Computed]
    public function periodLabel(): string
    {
        return (self::INDONESIAN_MONTHS[$this->month] ?? 'Bulan').' '.$this->year;
    }

    #[Computed]
    public function wallets(): Collection
    {
        return auth()->user()->wallets()->orderBy('sort_order')->orderBy('id')->get();
    }

    #[Computed]
    public function summary(): array
    {
        [$start, $end] = $this->periodBounds();

        $baseQuery = auth()->user()
            ->transactions()
            ->whereBetween('transacted_at', [$start, $end])
            ->when($this->walletFilter, fn ($q) => $q->where('wallet_id', $this->walletFilter));

        $income = (int) (clone $baseQuery)->where('type', 'income')->sum('amount');
        $expense = (int) (clone $baseQuery)->where('type', 'expense')->sum('amount');
        $net = $income - $expense;
        $savingsRate = $income > 0 ? (int) round(($net / $income) * 100) : 0;

        return [
            'income' => $income,
            'expense' => $expense,
            'net' => $net,
            'savings_rate' => $savingsRate,
        ];
    }

    #[Computed]
    public function expenseBreakdown(): Collection
    {
        return $this->breakdownByType('expense', $this->summary['expense']);
    }

    #[Computed]
    public function incomeBreakdown(): Collection
    {
        return $this->breakdownByType('income', $this->summary['income']);
    }

    public function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format(abs($amount), 0, ',', '.');
    }

    private function breakdownByType(string $type, int $total): Collection
    {
        [$start, $end] = $this->periodBounds();

        return auth()->user()
            ->transactions()
            ->with('category')
            ->selectRaw('category_id, SUM(amount) as total_amount, COUNT(*) as tx_count')
            ->where('type', $type)
            ->whereBetween('transacted_at', [$start, $end])
            ->when($this->walletFilter, fn ($q) => $q->where('wallet_id', $this->walletFilter))
            ->groupBy('category_id')
            ->orderByDesc('total_amount')
            ->get()
            ->map(function ($row) use ($total) {
                $amount = (int) $row->total_amount;
                $pct = $total > 0 ? (int) round(($amount / $total) * 100) : 0;

                return [
                    'name' => $row->category?->name ?? 'Tanpa Kategori',
                    'icon' => $row->category?->icon ?? '💳',
                    'amount' => $amount,
                    'count' => (int) $row->tx_count,
                    'percentage' => $pct,
                ];
            });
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
        return view('livewire.reports');
    }
}
