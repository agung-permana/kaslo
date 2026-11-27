<?php

namespace App\Livewire;

use App\Models\Wallet;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dompet & Rekening — Kaslo')]
class Wallets extends Component
{
    public ?int $editingId = null;

    public string $name = '';

    public string $subtitle = '';

    public string $type = 'bank';

    public string $color = 'emerald';

    public string $initial_balance = '0';

    public function save(): void
    {
        $this->initial_balance = preg_replace('/[^0-9-]/', '', $this->initial_balance) ?: '0';

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:100'],
            'subtitle' => ['nullable', 'string', 'max:120'],
            'type' => ['required', Rule::in(['bank', 'ewallet', 'cash', 'investment', 'other'])],
            'color' => ['required', Rule::in(['emerald', 'blue', 'amber', 'rose', 'violet', 'slate'])],
            'initial_balance' => ['required', 'integer'],
        ], [
            'name.required' => 'Nama dompet wajib diisi.',
        ]);

        if ($this->editingId) {
            $wallet = auth()->user()->wallets()->findOrFail($this->editingId);
            $wallet->update([
                'name' => $validated['name'],
                'subtitle' => $validated['subtitle'] ?: null,
                'type' => $validated['type'],
                'color' => $validated['color'],
            ]);
            $message = 'Dompet diperbarui';
        } else {
            $nextSort = ((int) auth()->user()->wallets()->max('sort_order')) + 1;
            Wallet::create([
                'user_id' => auth()->id(),
                'name' => $validated['name'],
                'subtitle' => $validated['subtitle'] ?: null,
                'type' => $validated['type'],
                'color' => $validated['color'],
                'initial_balance' => (int) $validated['initial_balance'],
                'balance' => (int) $validated['initial_balance'],
                'sort_order' => $nextSort,
            ]);
            $message = 'Dompet ditambahkan';
        }

        $this->resetForm();
        $this->dispatch('notify', message: $message);
    }

    public function edit(int $walletId): void
    {
        $wallet = auth()->user()->wallets()->findOrFail($walletId);
        $this->editingId = $wallet->id;
        $this->name = $wallet->name;
        $this->subtitle = $wallet->subtitle ?? '';
        $this->type = $wallet->type;
        $this->color = $wallet->color;
        $this->initial_balance = (string) $wallet->initial_balance;
    }

    public function toggleArchive(int $walletId): void
    {
        $wallet = auth()->user()->wallets()->findOrFail($walletId);
        $wallet->update(['is_archived' => ! $wallet->is_archived]);
        $this->dispatch('notify', message: $wallet->is_archived ? 'Dompet diarsipkan' : 'Dompet diaktifkan kembali');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->subtitle = '';
        $this->type = 'bank';
        $this->color = 'emerald';
        $this->initial_balance = '0';
        $this->resetErrorBag();
    }

    #[Computed]
    public function wallets(): Collection
    {
        return auth()->user()
            ->wallets()
            ->orderBy('is_archived')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function formatRupiah(int $amount): string
    {
        return 'Rp '.number_format(abs($amount), 0, ',', '.');
    }

    public function render()
    {
        return view('livewire.wallets');
    }
}
