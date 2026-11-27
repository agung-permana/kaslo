<?php

namespace Tests\Feature;

use App\Livewire\Budgets;
use App\Livewire\Categories;
use App\Livewire\Reports;
use App\Livewire\Transactions;
use App\Livewire\Wallets;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SupportingPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_transactions_page_can_filter_edit_and_delete(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Tunai',
            'type' => 'cash',
            'initial_balance' => 500000,
            'balance' => 500000,
        ]);
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Makan',
            'icon' => '🍜',
            'type' => 'expense',
        ]);

        $tx = app(TransactionService::class)->create($user, [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 50000,
            'note' => 'Bakso Malang',
            'transacted_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(Transactions::class)
            ->assertSee('Bakso Malang')
            ->set('search', 'Bakso')
            ->assertSee('Bakso Malang')
            ->call('startEdit', $tx->id)
            ->set('editAmount', '75000')
            ->set('editNote', 'Bakso & Es Teh')
            ->call('updateTransaction')
            ->assertHasNoErrors();

        $this->assertSame(425000, $wallet->fresh()->balance);

        Livewire::actingAs($user)
            ->test(Transactions::class)
            ->assertSee('Bakso & Es Teh')
            ->call('deleteTransaction', $tx->id);

        $this->assertSame(500000, $wallet->fresh()->balance);
    }

    public function test_budgets_and_reports_pages_work(): void
    {
        $user = User::factory()->create();
        $wallet = Wallet::create([
            'user_id' => $user->id,
            'name' => 'BCA',
            'type' => 'bank',
            'initial_balance' => 2000000,
            'balance' => 2000000,
        ]);
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Transport',
            'icon' => '⛽',
            'type' => 'expense',
        ]);

        app(TransactionService::class)->create($user, [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 100000,
            'note' => 'Bensin',
            'transacted_at' => now(),
        ]);

        Livewire::actingAs($user)
            ->test(Budgets::class)
            ->set('globalAmount', '2000000')
            ->call('saveGlobalBudget')
            ->assertHasNoErrors()
            ->set('selectedCategoryId', $category->id)
            ->set('categoryAmount', '500000')
            ->call('saveCategoryBudget')
            ->assertHasNoErrors()
            ->assertSee('Transport')
            ->assertSee('20%');

        Livewire::actingAs($user)
            ->test(Reports::class)
            ->assertSee('Transport')
            ->assertSee('Rp 100.000');
    }

    public function test_wallets_categories_and_csv_export_work(): void
    {
        $user = User::factory()->create();

        Livewire::actingAs($user)
            ->test(Wallets::class)
            ->set('name', 'Mandiri')
            ->set('type', 'bank')
            ->set('color', 'blue')
            ->set('initial_balance', '1500000')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Mandiri');

        Livewire::actingAs($user)
            ->test(Categories::class)
            ->set('name', 'Hiburan')
            ->set('icon', '🎬')
            ->set('type', 'expense')
            ->set('color', 'violet')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSee('Hiburan');

        $wallet = $user->wallets()->firstOrFail();
        $category = $user->categories()->firstOrFail();

        app(TransactionService::class)->create($user, [
            'wallet_id' => $wallet->id,
            'category_id' => $category->id,
            'type' => 'expense',
            'amount' => 45000,
            'note' => 'Bioskop',
            'transacted_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('transactions.export'));
        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('content-type'));
        $this->assertStringContainsString('Bioskop', $response->streamedContent());
    }
}
