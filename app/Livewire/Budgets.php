<?php

namespace App\Livewire;

use App\Models\Budget;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Anggaran — Kaslo')]
class Budgets extends Component
{
    public int $month;

    public int $year;

    public string $globalAmount = '';

    public ?int $selectedCategoryId = null;

    public string $categoryAmount = '';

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
        $this->syncFormValues();
    }

    #[On('transaction-saved')]
    public function refreshBudgets(): void
    {
        unset($this->globalBudgetSummary, $this->categoryBudgets);
    }

    public function previousMonth(): void
    {
        $date = Carbon::create($this->year, $this->month, 1)->subMonth();
        $this->month = (int) $date->month;
        $this->year = (int) $date->year;
        $this->syncFormValues();
    }

    public function nextMonth(): void
    {
        $date = Carbon::create($this->year, $this->month, 1)->addMonth();
        $this->month = (int) $date->month;
        $this->year = (int) $date->year;
        $this->syncFormValues();
    }

    public function saveGlobalBudget(): void
    {
        $this->globalAmount = preg_replace('/\D/', '', $this->globalAmount) ?? '';
        $validated = $this->validate([
            'globalAmount' => ['required', 'integer', 'min:1'],
        ], [
            'globalAmount.required' => 'Nominal anggaran bulanan wajib diisi.',
            'globalAmount.min' => 'Nominal minimal Rp 1.',
        ]);

        $budget = Budget::query()
            ->where('user_id', auth()->id())
            ->whereNull('category_id')
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->first();

        if ($budget) {
            $budget->update(['amount' => (int) $validated['globalAmount']]);
        } else {
            Budget::create([
                'user_id' => auth()->id(),
                'category_id' => null,
                'month' => $this->month,
                'year' => $this->year,
                'amount' => (int) $validated['globalAmount'],
            ]);
        }

        $this->dispatch('notify', message: 'Anggaran bulanan disimpan');
    }

    public function saveCategoryBudget(): void
    {
        $this->categoryAmount = preg_replace('/\D/', '', $this->categoryAmount) ?? '';
        $validated = $this->validate([
            'selectedCategoryId' => [
                'required',
                Rule::exists('categories', 'id')
                    ->where('user_id', auth()->id())
                    ->where('type', 'expense'),
            ],
            'categoryAmount' => ['required', 'integer', 'min:1'],
        ], [
            'selectedCategoryId.required' => 'Pilih kategori pengeluaran.',
            'categoryAmount.required' => 'Nominal anggaran wajib diisi.',
        ]);

        Budget::updateOrCreate(
            [
                'user_id' => auth()->id(),
                'category_id' => (int) $validated['selectedCategoryId'],
                'month' => $this->month,
                'year' => $this->year,
            ],
            ['amount' => (int) $validated['categoryAmount']]
        );

        $this->categoryAmount = '';
        $this->dispatch('notify', message: 'Anggaran kategori disimpan');
    }

    public function deleteBudget(int $budgetId): void
    {
        Budget::query()
            ->where('user_id', auth()->id())
            ->where('id', $budgetId)
            ->delete();

        $this->syncFormValues();
        $this->dispatch('notify', message: 'Anggaran dihapus');
    }

    #[Computed]
    public function periodLabel(): string
    {
        return (self::INDONESIAN_MONTHS[$this->month] ?? 'Bulan').' '.$this->year;
    }

    #[Computed]
    public function expenseCategories(): Collection
    {
        return auth()->user()
            ->categories()
            ->where('type', 'expense')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function globalBudgetSummary(): array
    {
        [$start, $end] = $this->periodBounds();

        $budget = Budget::query()
            ->where('user_id', auth()->id())
            ->whereNull('category_id')
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->first();

        $spent = (int) auth()->user()
            ->transactions()
            ->where('type', 'expense')
            ->whereBetween('transacted_at', [$start, $end])
            ->sum('amount');

        $limit = $budget ? (int) $budget->amount : 0;
        $percentage = $limit > 0 ? (int) round(($spent / $limit) * 100) : 0;

        return [
            'id' => $budget?->id,
            'limit' => $limit,
            'spent' => $spent,
            'percentage' => $percentage,
            'bar_width' => min(100, max(0, $percentage)),
        ];
    }

    #[Computed]
    public function categoryBudgets(): Collection
    {
        [$start, $end] = $this->periodBounds();

        $spentByCategory = auth()->user()
            ->transactions()
            ->selectRaw('category_id, SUM(amount) as total_spent')
            ->where('type', 'expense')
            ->whereNotNull('category_id')
            ->whereBetween('transacted_at', [$start, $end])
            ->groupBy('category_id')
            ->pluck('total_spent', 'category_id');

        return Budget::query()
            ->with('category')
            ->where('user_id', auth()->id())
            ->whereNotNull('category_id')
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->get()
            ->map(function (Budget $budget) use ($spentByCategory) {
                $spent = (int) ($spentByCategory[$budget->category_id] ?? 0);
                $pct = $budget->amount > 0 ? (int) round(($spent / $budget->amount) * 100) : 0;

                return [
                    'id' => $budget->id,
                    'category_name' => $budget->category?->name ?? 'Kategori',
                    'category_icon' => $budget->category?->icon ?? '💳',
                    'limit' => (int) $budget->amount,
                    'spent' => $spent,
                    'percentage' => $pct,
                    'bar_width' => min(100, max(0, $pct)),
                ];
            });
    }

    public function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format(abs($amount), 0, ',', '.');
    }

    private function syncFormValues(): void
    {
        $global = Budget::query()
            ->where('user_id', auth()->id())
            ->whereNull('category_id')
            ->where('month', $this->month)
            ->where('year', $this->year)
            ->first();

        $this->globalAmount = $global ? (string) $global->amount : '';
        if (! $this->selectedCategoryId) {
            $this->selectedCategoryId = $this->expenseCategories->first()?->id;
        }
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
        return view('livewire.budgets');
    }
}
