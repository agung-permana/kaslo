<?php

namespace Tests\Feature;

use App\Livewire\Budgets;
use App\Livewire\Categories;
use App\Livewire\Transactions;
use App\Livewire\Wallets;
use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_modify_another_users_records(): void
    {
        $owner = User::factory()->create();
        $attacker = User::factory()->create();

        $wallet = Wallet::create([
            'user_id' => $owner->id,
            'name' => 'BCA Owner',
            'type' => 'bank',
            'initial_balance' => 1000000,
            'balance' => 1000000,
        ]);

        $category = Category::create([
            'user_id' => $owner->id,
            'name' => 'Gaji Owner',
            'icon' => '💰',
            'type' => 'income',
        ]);

        $budget = Budget::create([
            'user_id' => $owner->id,
            'category_id' => null,
            'month' => (int) now()->month,
            'year' => (int) now()->year,
            'amount' => 3000000,
        ]);

        $tx = app(TransactionService::class)->create($owner, [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'income',
            'amount' => 500000,
            'note' => 'Rahasia Owner',
            'transacted_at' => now(),
        ]);

        // CSV export of attacker must not contain owner's transaction
        $csv = $this->actingAs($attacker)->get(route('transactions.export'))->assertOk()->streamedContent();
        $this->assertStringNotContainsString('Rahasia Owner', $csv);

        // Budgets delete ignores another user's budget
        Livewire::actingAs($attacker)->test(Budgets::class)->call('deleteBudget', $budget->id);
        $this->assertDatabaseHas('budgets', ['id' => $budget->id]);

        // Categories delete ignores another user's category
        Livewire::actingAs($attacker)->test(Categories::class)->call('delete', $category->id);
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        // Wallets edit returns 404 for another user's wallet
        Livewire::actingAs($attacker)
            ->test(Wallets::class)
            ->call('edit', $wallet->id)
            ->assertNotFound();

        // Transactions delete returns 404 for another user's transaction
        Livewire::actingAs($attacker)
            ->test(Transactions::class)
            ->call('deleteTransaction', $tx->id)
            ->assertNotFound();

        $this->assertDatabaseHas('transactions', ['id' => $tx->id]);
    }
}
