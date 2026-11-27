<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class TransactionServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_updates_wallet_balances_for_income_expense_and_transfer(): void
    {
        $user = User::factory()->create();
        $bca = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Bank BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
            'balance' => 1000000,
        ]);
        $gopay = Wallet::create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'type' => 'ewallet',
            'initial_balance' => 200000,
            'balance' => 200000,
        ]);
        $expenseCategory = Category::create([
            'user_id' => $user->id,
            'name' => 'Makan',
            'icon' => '🍜',
            'type' => 'expense',
        ]);
        $incomeCategory = Category::create([
            'user_id' => $user->id,
            'name' => 'Gaji',
            'icon' => '💰',
            'type' => 'income',
        ]);

        $service = app(TransactionService::class);

        $income = $service->create($user, [
            'wallet_id' => $bca->id,
            'category_id' => $incomeCategory->id,
            'type' => 'income',
            'amount' => 500000,
        ]);
        $this->assertSame(1500000, $bca->fresh()->balance);

        $expense = $service->create($user, [
            'wallet_id' => $gopay->id,
            'category_id' => $expenseCategory->id,
            'type' => 'expense',
            'amount' => 50000,
        ]);
        $this->assertSame(150000, $gopay->fresh()->balance);

        $transfer = $service->create($user, [
            'wallet_id' => $bca->id,
            'to_wallet_id' => $gopay->id,
            'type' => 'transfer',
            'amount' => 300000,
        ]);
        $this->assertSame(1200000, $bca->fresh()->balance);
        $this->assertSame(450000, $gopay->fresh()->balance);

        $service->update($expense, [
            'wallet_id' => $gopay->id,
            'category_id' => $expenseCategory->id,
            'type' => 'expense',
            'amount' => 100000,
        ]);
        $this->assertSame(400000, $gopay->fresh()->balance);

        $service->delete($transfer);
        $this->assertSame(1500000, $bca->fresh()->balance);
        $this->assertSame(100000, $gopay->fresh()->balance);

        $service->delete($income);
        $this->assertSame(1000000, $bca->fresh()->balance);
    }

    public function test_it_rejects_transfer_to_same_wallet(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Tunai',
            'type' => 'cash',
            'initial_balance' => 100000,
            'balance' => 100000,
        ]);

        $this->expectException(InvalidArgumentException::class);

        app(TransactionService::class)->create($user, [
            'wallet_id' => $wallet->id,
            'to_wallet_id' => $wallet->id,
            'type' => 'transfer',
            'amount' => 25000,
        ]);
    }
}
