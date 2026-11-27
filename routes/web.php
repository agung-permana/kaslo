<?php

use App\Http\Controllers\ExportTransactionsController;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Budgets;
use App\Livewire\Categories;
use App\Livewire\Dashboard;
use App\Livewire\More;
use App\Livewire\Profile;
use App\Livewire\Reports;
use App\Livewire\Transactions;
use App\Livewire\Wallets;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::middleware('auth')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/transactions', Transactions::class)->name('transactions');
    Route::get('/reports', Reports::class)->name('reports');
    Route::get('/budgets', Budgets::class)->name('budgets');
    Route::get('/wallets', Wallets::class)->name('wallets');
    Route::get('/categories', Categories::class)->name('categories');
    Route::get('/profile', Profile::class)->name('profile');
    Route::get('/more', More::class)->name('more');
    Route::get('/export/transactions', ExportTransactionsController::class)->name('transactions.export');
});
