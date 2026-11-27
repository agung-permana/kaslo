<?php

namespace Tests\Feature;

use App\Livewire\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileAndThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_requires_auth_and_updates_name_and_email(): void
    {
        $this->get('/profile')->assertRedirect('/login');

        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@kaslo.test',
        ]);

        $other = User::factory()->create([
            'email' => 'dipakai@kaslo.test',
        ]);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('name', 'Nama Baru')
            ->set('email', $other->email)
            ->call('updateProfile')
            ->assertHasErrors(['email']);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('name', 'Nama Baru')
            ->set('email', 'baru@kaslo.test')
            ->call('updateProfile')
            ->assertHasNoErrors()
            ->assertDispatched('notify');

        $this->assertSame('Nama Baru', $user->fresh()->name);
        $this->assertSame('baru@kaslo.test', $user->fresh()->email);
    }

    public function test_user_can_change_password_with_valid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => 'old-password',
        ]);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('current_password', 'wrong-password')
            ->set('password', 'new-password-123')
            ->set('password_confirmation', 'new-password-123')
            ->call('updatePassword')
            ->assertHasErrors(['current_password']);

        Livewire::actingAs($user)
            ->test(Profile::class)
            ->set('current_password', 'old-password')
            ->set('password', 'new-password-123')
            ->set('password_confirmation', 'new-password-123')
            ->call('updatePassword')
            ->assertHasNoErrors()
            ->assertDispatched('notify');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }

    public function test_more_page_includes_dark_mode_toggle_and_profile_link(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('more'))
            ->assertOk()
            ->assertSee('Mode Gelap (Dark Mode)')
            ->assertSee(route('profile'));
    }
}
