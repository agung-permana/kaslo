<?php

namespace App\Livewire;

use App\Services\TransactionService;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickTransactionModal extends Component
{
    public bool $isOpen = false;

    public string $type = 'expense';

    public string $amount = '';

    public ?int $category_id = null;

    public ?int $wallet_id = null;

    public ?int $to_wallet_id = null;

    public string $note = '';

    public string $transacted_at = '';

    public function mount(): void
    {
        $this->resetFormDefaults();
    }

    #[On('open-quick-transaction')]
    public function open(?string $type = null): void
    {
        $this->resetErrorBag();
        $this->resetFormDefaults();

        if ($type && in_array($type, ['expense', 'income', 'transfer'], true)) {
            $this->type = $type;
            $this->syncDefaultCategory();
        }

        $this->isOpen = true;
    }

    public function close(): void
    {
        $this->isOpen = false;
    }

    public function setType(string $type): void
    {
        if (! in_array($type, ['expense', 'income', 'transfer'], true)) {
            return;
        }

        $this->type = $type;
        $this->resetErrorBag();
        $this->syncDefaultCategory();

        if ($type === 'transfer' && ! $this->to_wallet_id) {
            $this->to_wallet_id = $this->wallets
                ->firstWhere('id', '!=', $this->wallet_id)?->id;
        }
    }

    public function save(TransactionService $service): void
    {
        $user = auth()->user();

        $rules = [
            'type' => ['required', Rule::in(['expense', 'income', 'transfer'])],
            'amount' => ['required', 'integer', 'min:1'],
            'wallet_id' => [
                'required',
                Rule::exists('wallets', 'id')->where('user_id', $user->id),
            ],
            'note' => ['nullable', 'string', 'max:255'],
            'transacted_at' => ['required', 'date'],
        ];

        if ($this->type === 'transfer') {
            $rules['to_wallet_id'] = [
                'required',
                'different:wallet_id',
                Rule::exists('wallets', 'id')->where('user_id', $user->id),
            ];
        } else {
            $rules['category_id'] = [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $user->id),
            ];
        }

        // Strip thousand separators if user/JS sent formatted digits
        $this->amount = preg_replace('/\D/', '', $this->amount) ?? '';

        $validated = $this->validate($rules, [
            'amount.required' => 'Nominal wajib diisi.',
            'amount.min' => 'Nominal minimal Rp 1.',
            'wallet_id.required' => 'Pilih sumber dana.',
            'to_wallet_id.required' => 'Pilih dompet tujuan.',
            'to_wallet_id.different' => 'Dompet tujuan harus berbeda dengan sumber dana.',
            'category_id.required' => 'Pilih kategori.',
        ]);

        try {
            $service->create($user, [
                'type' => $validated['type'],
                'amount' => (int) $validated['amount'],
                'wallet_id' => (int) $validated['wallet_id'],
                'to_wallet_id' => $validated['type'] === 'transfer' ? (int) $validated['to_wallet_id'] : null,
                'category_id' => $validated['type'] !== 'transfer' ? (int) $validated['category_id'] : null,
                'note' => $validated['note'] ?: null,
                'transacted_at' => $validated['transacted_at'],
            ]);
        } catch (InvalidArgumentException $e) {
            $this->addError('amount', $e->getMessage());

            return;
        }

        $this->isOpen = false;
        $this->dispatch('transaction-saved');
        $this->dispatch('notify', message: 'Transaksi berhasil disimpan');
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
    public function categories(): Collection
    {
        if ($this->type === 'transfer') {
            return collect();
        }

        return auth()->user()
            ->categories()
            ->where('type', $this->type)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function resetFormDefaults(): void
    {
        $this->type = 'expense';
        $this->amount = '';
        $this->note = '';
        $this->transacted_at = now()->format('Y-m-d\TH:i');
        $this->wallet_id = $this->wallets->first()?->id;
        $this->to_wallet_id = $this->wallets->firstWhere('id', '!=', $this->wallet_id)?->id;
        $this->syncDefaultCategory();
    }

    private function syncDefaultCategory(): void
    {
        if ($this->type === 'transfer') {
            $this->category_id = null;

            return;
        }

        $this->category_id = auth()->user()
            ->categories()
            ->where('type', $this->type)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->value('id');
    }

    public function render()
    {
        return view('livewire.quick-transaction-modal');
    }
}
