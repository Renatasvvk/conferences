<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private function registrationData(): array
    {
        return [
            'first_name' => 'Naujas',
            'last_name' => 'Klientas',
            'email' => 'naujas@example.test',
            'password' => 'Slaptas123',
            'password_confirmation' => 'Slaptas123',
        ];
    }

    public function test_guest_sees_authentication_forms(): void
    {
        $this->get(route('login'))->assertOk()
            ->assertSee('autocomplete="current-password"', false);
        $this->get(route('register'))->assertOk()
            ->assertSee('name="password_confirmation"', false)
            ->assertDontSee('name="role"', false);
    }

    public function test_registration_hashes_password_and_only_assigns_the_client_role(): void
    {
        $this->seed();

        $this->post(route('register.store'), [
            ...$this->registrationData(),
            'email' => 'NAUJAS@example.test',
            'role' => 'administrator',
            'role_id' => 3,
        ])->assertRedirect(route('home'))->assertSessionHas('status', __('app.account_created'));

        $user = User::where('email', 'naujas@example.test')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('Slaptas123', $user->password);
        $this->assertTrue(Hash::check('Slaptas123', $user->password));
        $this->assertSame(['client'], $user->roles->pluck('name')->all());

        $this->get(route('home'))->assertOk()->assertSee('Naujas Klientas');
        $this->get(route('register'))->assertRedirect(route('home'));
    }

    public function test_registration_rejects_bad_data_and_duplicate_email(): void
    {
        $this->seed();

        $this->post(route('register.store'), [])->assertSessionHasErrors(['first_name', 'last_name', 'email', 'password']);
        $this->post(route('register.store'), [
            ...$this->registrationData(),
            'email' => 'RENATAS@example.test',
            'password_confirmation' => 'Different123',
        ])->assertSessionHasErrors(['email', 'password']);

        $longPassword = str_repeat('ą', 37);
        $this->post(route('register.store'), [
            ...$this->registrationData(),
            'password' => $longPassword,
            'password_confirmation' => $longPassword,
        ])->assertSessionHasErrors('password');

        $this->assertGuest();
        $this->assertDatabaseCount('users', 4);
    }

    public function test_login_regenerates_the_session_and_logout_invalidates_it(): void
    {
        $this->seed();
        $this->withSession(['example' => 'session value']);
        $previousId = session()->getId();

        $this->post(route('login.store'), [
            'email' => 'ONA@example.test',
            'password' => 'Konferencija123',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs(User::where('email', 'ona@example.test')->firstOrFail());
        $this->assertNotSame($previousId, session()->getId());
        $previousToken = session()->token();

        $this->post(route('logout'))->assertRedirect(route('home'))->assertSessionMissing('example');
        $this->assertGuest();
        $this->assertNotSame($previousToken, session()->token());
    }

    public function test_wrong_password_does_not_log_in(): void
    {
        $this->seed();
        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'petras@example.test',
            'password' => 'wrong-password',
        ])->assertRedirect(route('login'))->assertSessionHasErrors(['email' => __('app.login_failed')]);

        $this->assertGuest();
    }
}
