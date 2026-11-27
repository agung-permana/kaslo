<?php

namespace App\Services;

use App\Models\Category;
use App\Models\User;
use App\Models\Wallet;

class UserSetupService
{
    /**
     * Provision default wallet and categories for a newly registered user.
     */
    public function initializeDefaults(User $user): void
    {
        if (! $user->wallets()->exists()) {
            Wallet::create([
                'user_id' => $user->id,
                'name' => 'Tunai',
                'subtitle' => 'Dompet Utama',
                'type' => 'cash',
                'color' => 'emerald',
                'initial_balance' => 0,
                'balance' => 0,
                'sort_order' => 1,
            ]);
        }

        if (! $user->categories()->exists()) {
            $defaults = [
                ['name' => 'Makan & Minum', 'icon' => '🍜', 'color' => 'orange', 'type' => 'expense', 'sort_order' => 1],
                ['name' => 'Transportasi', 'icon' => '⛽', 'color' => 'blue', 'type' => 'expense', 'sort_order' => 2],
                ['name' => 'Belanja Bulanan', 'icon' => '🛒', 'color' => 'violet', 'type' => 'expense', 'sort_order' => 3],
                ['name' => 'Tagihan & Utilitas', 'icon' => '⚡', 'color' => 'amber', 'type' => 'expense', 'sort_order' => 4],
                ['name' => 'Gaji Bulanan', 'icon' => '💰', 'color' => 'emerald', 'type' => 'income', 'sort_order' => 1],
                ['name' => 'Bonus & Lainnya', 'icon' => '🎁', 'color' => 'teal', 'type' => 'income', 'sort_order' => 2],
            ];

            foreach ($defaults as $category) {
                Category::create([
                    'user_id' => $user->id,
                    ...$category,
                ]);
            }
        }
    }
}
