<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TransactionService
{
    /**
     * Record a new transaction and atomically update wallet balances.
     *
     * @param  array{
     *     wallet_id: int,
     *     to_wallet_id?: int|null,
     *     category_id?: int|null,
     *     type: string,
     *     amount: int,
     *     note?: string|null,
     *     transacted_at?: \DateTimeInterface|string|null
     * }  $data
     */
    public function create(User $user, array $data): Transaction
    {
        $this->validatePayload($user, $data);

        return DB::transaction(function () use ($user, $data): Transaction {
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'wallet_id' => $data['wallet_id'],
                'to_wallet_id' => $data['type'] === 'transfer' ? ($data['to_wallet_id'] ?? null) : null,
                'category_id' => $data['type'] === 'transfer' ? null : ($data['category_id'] ?? null),
                'type' => $data['type'],
                'amount' => (int) $data['amount'],
                'note' => $data['note'] ?? null,
                'transacted_at' => isset($data['transacted_at'])
                    ? Carbon::parse($data['transacted_at'])
                    : now(),
            ]);

            $this->applyBalanceEffect($transaction, 1);

            return $transaction;
        });
    }

    /**
     * Update an existing transaction, reverting its old balance effect first.
     */
    public function update(Transaction $transaction, array $data): Transaction
    {
        $this->validatePayload($transaction->user, $data);

        return DB::transaction(function () use ($transaction, $data): Transaction {
            $this->applyBalanceEffect($transaction, -1);

            $transaction->update([
                'wallet_id' => $data['wallet_id'],
                'to_wallet_id' => $data['type'] === 'transfer' ? ($data['to_wallet_id'] ?? null) : null,
                'category_id' => $data['type'] === 'transfer' ? null : ($data['category_id'] ?? null),
                'type' => $data['type'],
                'amount' => (int) $data['amount'],
                'note' => $data['note'] ?? null,
                'transacted_at' => isset($data['transacted_at'])
                    ? Carbon::parse($data['transacted_at'])
                    : $transaction->transacted_at,
            ]);

            $this->applyBalanceEffect($transaction, 1);

            return $transaction->fresh();
        });
    }

    /**
     * Delete a transaction and revert its balance effect on affected wallets.
     */
    public function delete(Transaction $transaction): void
    {
        DB::transaction(function () use ($transaction): void {
            $this->applyBalanceEffect($transaction, -1);
            $transaction->delete();
        });
    }

    /**
     * Apply (+1) or revert (-1) the balance delta of a transaction on locked wallets.
     */
    private function applyBalanceEffect(Transaction $transaction, int $direction): void
    {
        $amount = (int) $transaction->amount * $direction;
        $walletIds = array_values(array_unique(array_filter([
            $transaction->wallet_id,
            $transaction->to_wallet_id,
        ])));

        sort($walletIds);

        $wallets = Wallet::query()
            ->whereIn('id', $walletIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');

        $sourceWallet = $wallets->get($transaction->wallet_id);

        if (! $sourceWallet) {
            throw new InvalidArgumentException('Sumber dompet tidak ditemukan.');
        }

        match ($transaction->type) {
            'expense' => $sourceWallet->decrement('balance', $amount),
            'income' => $sourceWallet->increment('balance', $amount),
            'transfer' => $this->applyTransferEffect($sourceWallet, $wallets->get($transaction->to_wallet_id), $amount),
            default => throw new InvalidArgumentException('Tipe transaksi tidak valid.'),
        };
    }

    private function applyTransferEffect(Wallet $source, ?Wallet $destination, int $amount): void
    {
        if (! $destination) {
            throw new InvalidArgumentException('Dompet tujuan transfer tidak ditemukan.');
        }

        $source->decrement('balance', $amount);
        $destination->increment('balance', $amount);
    }

    private function validatePayload(User $user, array $data): void
    {
        if ((int) ($data['amount'] ?? 0) <= 0) {
            throw new InvalidArgumentException('Nominal transaksi harus lebih dari 0.');
        }

        $type = $data['type'] ?? '';
        if (! in_array($type, ['expense', 'income', 'transfer'], true)) {
            throw new InvalidArgumentException('Tipe transaksi tidak valid.');
        }

        $sourceExists = Wallet::query()
            ->where('id', $data['wallet_id'] ?? 0)
            ->where('user_id', $user->id)
            ->exists();

        if (! $sourceExists) {
            throw new InvalidArgumentException('Dompet sumber tidak valid.');
        }

        if ($type === 'transfer') {
            $toWalletId = (int) ($data['to_wallet_id'] ?? 0);
            if ($toWalletId === (int) $data['wallet_id']) {
                throw new InvalidArgumentException('Dompet tujuan tidak boleh sama dengan dompet sumber.');
            }

            $destExists = Wallet::query()
                ->where('id', $toWalletId)
                ->where('user_id', $user->id)
                ->exists();

            if (! $destExists) {
                throw new InvalidArgumentException('Dompet tujuan tidak valid.');
            }
        }
    }
}
