<?php

namespace App\Livewire;

use App\Models\Transaction;
use App\Services\TransactionService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Riwayat Transaksi — Kaslo')]
class Transactions extends Component
{
    public string $search = '';

    public string $typeFilter = 'all';

    public ?int $walletFilter = null;

    public int $month;

    public int $year;

    public ?int $editingId = null;

    public string $editType = 'expense';

    public string $editAmount = '';

    public ?int $editCategoryId = null;

    public ?int $editWalletId = null;

    public ?int $editToWalletId = null;

    public string $editNote = '';

    public string $editTransactedAt = '';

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
    public function refreshList(): void
    {
        unset($this->groupedTransactions);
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

    public function startEdit(int $transactionId): void
    {
        $tx = auth()->user()->transactions()->findOrFail($transactionId);

        $this->resetErrorBag();
        $this->editingId = $tx->id;
        $this->editType = $tx->type;
        $this->editAmount = (string) $tx->amount;
        $this->editCategoryId = $tx->category_id;
        $this->editWalletId = $tx->wallet_id;
        $this->editToWalletId = $tx->to_wallet_id;
        $this->editNote = $tx->note ?? '';
        $this->editTransactedAt = $tx->transacted_at->format('Y-m-d\TH:i');
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->resetErrorBag();
    }

    public function updateTransaction(TransactionService $service): void
    {
        if (! $this->editingId) {
            return;
        }

        $tx = auth()->user()->transactions()->findOrFail($this->editingId);
        $user = auth()->user();

        $this->editAmount = preg_replace('/\D/', '', $this->editAmount) ?? '';

        $rules = [
            'editType' => ['required', Rule::in(['expense', 'income', 'transfer'])],
            'editAmount' => ['required', 'integer', 'min:1'],
            'editWalletId' => ['required', Rule::exists('wallets', 'id')->where('user_id', $user->id)],
            'editNote' => ['nullable', 'string', 'max:255'],
            'editTransactedAt' => ['required', 'date'],
        ];

        if ($this->editType === 'transfer') {
            $rules['editToWalletId'] = [
                'required',
                'different:editWalletId',
                Rule::exists('wallets', 'id')->where('user_id', $user->id),
            ];
        } else {
            $rules['editCategoryId'] = [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $user->id),
            ];
        }

        $validated = $this->validate($rules);

        try {
            $service->update($tx, [
                'type' => $validated['editType'],
                'amount' => (int) $validated['editAmount'],
                'wallet_id' => (int) $validated['editWalletId'],
                'to_wallet_id' => $validated['editType'] === 'transfer' ? (int) $validated['editToWalletId'] : null,
                'category_id' => $validated['editType'] !== 'transfer' ? (int) $validated['editCategoryId'] : null,
                'note' => $validated['editNote'] ?: null,
                'transacted_at' => $validated['editTransactedAt'],
            ]);
        } catch (InvalidArgumentException $e) {
            $this->addError('editAmount', $e->getMessage());

            return;
        }

        $this->editingId = null;
        $this->dispatch('transaction-saved');
        $this->dispatch('notify', message: 'Transaksi diperbarui');
    }

    public function deleteTransaction(int $transactionId, TransactionService $service): void
    {
        $tx = auth()->user()->transactions()->findOrFail($transactionId);
        $service->delete($tx);

        if ($this->editingId === $transactionId) {
            $this->editingId = null;
        }

        $this->dispatch('transaction-saved');
        $this->dispatch('notify', message: 'Transaksi dihapus');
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
    public function editCategories(): Collection
    {
        if ($this->editType === 'transfer') {
            return collect();
        }

        return auth()->user()
            ->categories()
            ->where('type', $this->editType)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function groupedTransactions(): Collection
    {
        $start = Carbon::create($this->year, $this->month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        return auth()->user()
            ->transactions()
            ->with(['category', 'wallet', 'toWallet'])
            ->whereBetween('transacted_at', [$start, $end])
            ->when($this->typeFilter !== 'all', fn ($q) => $q->where('type', $this->typeFilter))
            ->when($this->walletFilter, function ($q) {
                $walletId = $this->walletFilter;
                $q->where(function ($sub) use ($walletId) {
                    $sub->where('wallet_id', $walletId)
                        ->orWhere('to_wallet_id', $walletId);
                });
            })
            ->when(trim($this->search) !== '', function ($q) {
                $term = '%'.trim($this->search).'%';
                $q->where(function ($sub) use ($term) {
                    $sub->where('note', 'like', $term)
                        ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', $term));
                });
            })
            ->orderByDesc('transacted_at')
            ->orderByDesc('id')
            ->get()
            ->groupBy(fn (Transaction $tx) => $tx->transacted_at->format('Y-m-d'));
    }

    public function formatDayHeader(string $dateKey): string
    {
        $date = Carbon::parse($dateKey);
        if ($date->isToday()) {
            return 'Hari ini • '.$date->format('d').' '.substr(self::INDONESIAN_MONTHS[(int) $date->month] ?? '', 0, 3);
        }
        if ($date->isYesterday()) {
            return 'Kemarin • '.$date->format('d').' '.substr(self::INDONESIAN_MONTHS[(int) $date->month] ?? '', 0, 3);
        }

        return $date->format('d').' '.(self::INDONESIAN_MONTHS[(int) $date->month] ?? '').' '.$date->format('Y');
    }

    public function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format(abs($amount), 0, ',', '.');
    }

    public function render()
    {
        return view('livewire.transactions');
    }
}
