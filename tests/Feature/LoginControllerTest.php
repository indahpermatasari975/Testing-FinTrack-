<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_the_registration_page(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk()
            ->assertSee('Buat akun FinTrack')
            ->assertSee('Konfirmasi kata sandi')
            ->assertSee(route('login'), false);
    }

    public function test_registration_creates_a_user_and_redirects_to_login_before_authentication(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'FinTrack User',
            'email' => 'user@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'name' => 'FinTrack User',
            'email' => 'user@example.com',
        ]);

        $user = User::where('email', 'user@example.com')->firstOrFail();
        $this->assertGuest();
        $this->assertSame(true, Hash::check('secure-pass-123', $user->password));

        $this->post(route('login.authenticate'), [
            'email' => 'user@example.com',
            'password' => 'secure-pass-123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_returns_the_user_to_login(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertGuest();
    }

    public function test_guest_cannot_open_the_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_registration_rejects_an_email_that_is_already_registered(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $response = $this->post(route('register.store'), [
            'name' => 'Another User',
            'email' => 'user@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'secure-pass-123',
        ]);

        $response->assertSessionHasErrors(['email' => 'Email sudah terdaftar.']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'FinTrack User',
            'email' => 'user@example.com',
            'password' => 'secure-pass-123',
            'password_confirmation' => 'different-pass-123',
        ]);

        $response->assertSessionHasErrors(['password' => 'Konfirmasi kata sandi tidak cocok.']);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_rejects_passwords_shorter_than_eight_characters(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'FinTrack User',
            'email' => 'user@example.com',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors(['password' => 'Kata sandi minimal 8 karakter.']);
        $this->assertDatabaseCount('users', 0);
    }
}
