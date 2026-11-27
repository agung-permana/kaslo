<?php

namespace Tests\Feature;

use App\Livewire\Dashboard;
use App\Livewire\QuickTransactionModal;
use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DashboardAndQuickEntryTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_balances_budget_wallets_and_transactions(): void
    {
        $user = User::factory()->create();
        $bca = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Bank BCA',
            'subtitle' => 'Tabungan Utama',
            'type' => 'bank',
            'color' => 'blue',
            'initial_balance' => 1000000,
            'balance' => 1000000,
        ]);
        $gopay = Wallet::create([
            'user_id' => $user->id,
            'name' => 'GoPay',
            'subtitle' => 'Jajan',
            'type' => 'ewallet',
            'color' => 'emerald',
            'initial_balance' => 500000,
            'balance' => 500000,
        ]);
        $makan = Category::create([
            'user_id' => $user->id,
            'name' => 'Makan & Minum',
            'icon' => '🍜',
            'color' => 'orange',
            'type' => 'expense',
        ]);

        Budget::create([
            'user_id' => $user->id,
            'category_id' => null,
            'month' => (int) now()->month,
            'year' => (int) now()->year,
            'amount' => 1000000,
        ]);

        app(TransactionService::class)->create($user, [
            'wallet_id' => $gopay->id,
            'category_id' => $makan->id,
            'type' => 'expense',
            'amount' => 250000,
            'note' => 'Makan Siang',
            'transacted_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->assertSee('Rp 1.250.000')
            ->assertSee('25% terpakai')
            ->assertSee('Bank BCA')
            ->assertSee('Makan Siang')
            ->call('selectWallet', $gopay->id)
            ->assertSee('Saldo GoPay')
            ->assertSee('Rp 250.000')
            ->call('toggleHideBalance')
            ->assertSee('Rp ••••••••');

        $this->assertTrue($user->fresh()->hide_balance);
    }

    public function test_quick_transaction_modal_creates_expense_and_transfer(): void
    {
        $user = User::factory()->create();
        $bca = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Bank BCA',
            'type' => 'bank',
            'initial_balance' => 1000000,
            'balance' => 1000000,
        ]);
        $tunai = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Tunai',
            'type' => 'cash',
            'initial_balance' => 100000,
            'balance' => 100000,
        ]);
        $makan = Category::create([
            'user_id' => $user->id,
            'name' => 'Makan',
            'icon' => '🍜',
            'type' => 'expense',
        ]);

        Livewire::actingAs($user)
            ->test(QuickTransactionModal::class)
            ->call('open', 'expense')
            ->set('amount', '50.000')
            ->set('category_id', $makan->id)
            ->set('wallet_id', $tunai->id)
            ->set('note', 'Kopi Susu')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('transaction-saved')
            ->assertDispatched('notify');

        $this->assertSame(50000, $tunai->fresh()->balance);

        Livewire::actingAs($user)
            ->test(QuickTransactionModal::class)
            ->call('open', 'transfer')
            ->set('amount', '200000')
            ->set('wallet_id', $bca->id)
            ->set('to_wallet_id', $tunai->id)
            ->set('note', 'Tarik Tunai')
            ->call('save')
            ->assertHasNoErrors()
            ->assertDispatched('transaction-saved');

        $this->assertSame(800000, $bca->fresh()->balance);
        $this->assertSame(250000, $tunai->fresh()->balance);
    }
}
