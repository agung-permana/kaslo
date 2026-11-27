<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\More;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuthAndShellTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/reports')->assertRedirect('/login');
        $this->get('/budgets')->assertRedirect('/login');
        $this->get('/more')->assertRedirect('/login');
    }

    public function test_user_can_register_and_receive_default_wallet_and_categories(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Budi Santoso')
            ->set('email', 'budi@kaslo.test')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $user = User::where('email', 'budi@kaslo.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame(1, $user->wallets()->count());
        $this->assertSame(6, $user->categories()->count());
    }

    public function test_authenticated_user_can_login_access_shell_pages_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'kaslo@kaslo.test',
            'password' => 'secret123',
        ]);

        Livewire::test(Login::class)
            ->set('email', 'kaslo@kaslo.test')
            ->set('password', 'secret123')
            ->call('authenticate')
            ->assertRedirect(route('dashboard'));

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Laporan')
            ->assertSee('Anggaran')
            ->assertSee('Lainnya');

        $this->actingAs($user)->get(route('reports'))->assertOk();
        $this->actingAs($user)->get(route('budgets'))->assertOk();
        $this->actingAs($user)->get(route('more'))->assertOk();

        Livewire::actingAs($user)
            ->test(More::class)
            ->call('logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
