<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TransactionService;
use Illuminate\Database\Seeder;

class DemoFinanceSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@kaslo.test'],
            [
                'name' => 'Pengguna Kaslo',
                'password' => 'password',
                'default_currency' => 'IDR',
                'hide_balance' => false,
            ]
        );

        if ($user->wallets()->exists()) {
            return;
        }

        $bca = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Bank BCA',
            'subtitle' => 'Tabungan Utama',
            'type' => 'bank',
            'color' => 'blue',
            'initial_balance' => 2700000,
            'balance' => 2700000,
            'sort_order' => 1,
        ]);

        $gopay = Wallet::create([
            'user_id' => $user->id,
            'name' => 'GoPay / QRIS',
            'subtitle' => 'Jajan & Transport',
            'type' => 'ewallet',
            'color' => 'emerald',
            'initial_balance' => 1495000,
            'balance' => 1495000,
            'sort_order' => 2,
        ]);

        $tunai = Wallet::create([
            'user_id' => $user->id,
            'name' => 'Tunai',
            'subtitle' => 'Dompet Fisik',
            'type' => 'cash',
            'color' => 'amber',
            'initial_balance' => 2235000,
            'balance' => 2235000,
            'sort_order' => 3,
        ]);

        $makan = Category::create(['user_id' => $user->id, 'name' => 'Makan & Minum', 'icon' => '🍜', 'color' => 'orange', 'type' => 'expense', 'sort_order' => 1]);
        $transport = Category::create(['user_id' => $user->id, 'name' => 'Transportasi', 'icon' => '⛽', 'color' => 'blue', 'type' => 'expense', 'sort_order' => 2]);
        $belanja = Category::create(['user_id' => $user->id, 'name' => 'Belanja Bulanan', 'icon' => '🛒', 'color' => 'violet', 'type' => 'expense', 'sort_order' => 3]);
        $tagihan = Category::create(['user_id' => $user->id, 'name' => 'Tagihan & Utilitas', 'icon' => '⚡', 'color' => 'amber', 'type' => 'expense', 'sort_order' => 4]);

        $gaji = Category::create(['user_id' => $user->id, 'name' => 'Gaji Bulanan', 'icon' => '💰', 'color' => 'emerald', 'type' => 'income', 'sort_order' => 1]);
        Category::create(['user_id' => $user->id, 'name' => 'Bonus & Lainnya', 'icon' => '🎁', 'color' => 'teal', 'type' => 'income', 'sort_order' => 2]);

        $now = now();

        Budget::create([
            'user_id' => $user->id,
            'category_id' => null,
            'month' => (int) $now->month,
            'year' => (int) $now->year,
            'amount' => 5000000,
        ]);

        $service = app(TransactionService::class);

        $service->create($user, [
            'wallet_id' => $bca->id,
            'category_id' => $gaji->id,
            'type' => 'income',
            'amount' => 8500000,
            'note' => 'Gaji Bulanan',
            'transacted_at' => $now->copy()->startOfMonth()->addDays(24)->setTime(9, 0),
        ]);

        $service->create($user, [
            'wallet_id' => $bca->id,
            'category_id' => $belanja->id,
            'type' => 'expense',
            'amount' => 2100000,
            'note' => 'Belanja Kebutuhan Rumah',
            'transacted_at' => $now->copy()->subDays(3)->setTime(15, 20),
        ]);

        $service->create($user, [
            'wallet_id' => $bca->id,
            'category_id' => $tagihan->id,
            'type' => 'expense',
            'amount' => 970000,
            'note' => 'Listrik & Internet',
            'transacted_at' => $now->copy()->subDays(2)->setTime(10, 10),
        ]);

        $service->create($user, [
            'wallet_id' => $tunai->id,
            'category_id' => $transport->id,
            'type' => 'expense',
            'amount' => 35000,
            'note' => 'Isi Bensin Pertamax',
            'transacted_at' => $now->copy()->subDay()->setTime(18, 15),
        ]);

        $service->create($user, [
            'wallet_id' => $gopay->id,
            'category_id' => $makan->id,
            'type' => 'expense',
            'amount' => 45000,
            'note' => 'Makan Siang & Kopi',
            'transacted_at' => $now->copy()->setTime(12, 30),
        ]);
    }
}
