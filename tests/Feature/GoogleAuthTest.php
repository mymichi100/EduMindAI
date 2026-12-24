<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'http://127.0.0.1:8000/auth/google/callback',
        ]);
    }

    public function test_login_and_register_pages_show_google_button(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk dengan Google')
            ->assertSee('ATAU');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Daftar dengan Google')
            ->assertSee('ATAU');
    }

    public function test_google_redirect_sends_user_to_google(): void
    {
        Socialite::shouldReceive('driver->redirect')
            ->once()
            ->andReturn(redirect('https://accounts.google.com/o/oauth2/auth?client_id=test-client-id'));

        $this->get('/auth/google')
            ->assertRedirectContains('accounts.google.com');
    }

    public function test_google_redirect_explains_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->from('/login')
            ->get('/auth/google')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'belum dikonfigurasi',
            session('errors')->first('email'),
        );
    }

    public function test_new_google_user_is_registered_and_logged_in(): void
    {
        $this->fakeGoogleUser([
            'id' => 'google-123',
            'name' => 'Raka Pratama',
            'email' => 'Raka@Example.com',
        ]);

        $response = $this->get('/auth/google/callback?code=abc&state=valid');

        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('status');

        $user = User::where('email', 'raka@example.com')->firstOrFail();

        $this->assertSame('google-123', $user->google_id);
        $this->assertSame('Raka Pratama', $user->name);
        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertNotNull($user->email_verified_at);
        $this->assertNotNull($user->last_login_at);
        $this->assertNotEmpty($user->password);
        $this->assertAuthenticatedAs($user);
    }

    public function test_existing_email_account_is_linked_and_keeps_its_password_and_role(): void
    {
        $user = User::factory()->create([
            'name' => 'Raka Lama',
            'email' => 'raka@example.com',
            'password' => 'Password123',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->fakeGoogleUser([
            'id' => 'google-123',
            'name' => 'Raka Baru',
            'email' => 'raka@example.com',
        ]);

        $this->get('/auth/google/callback?code=abc&state=valid')->assertRedirect('/dashboard');

        $user->refresh();

        $this->assertSame('google-123', $user->google_id);
        $this->assertSame('Raka Lama', $user->name);
        $this->assertSame(User::ROLE_ADMIN, $user->role);
        $this->assertTrue(Hash::check('Password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_account_already_linked_to_another_user_is_rejected(): void
    {
        $user = User::factory()->create([
            'email' => 'raka@example.com',
            'google_id' => 'google-lain',
        ]);

        $this->fakeGoogleUser([
            'id' => 'google-123',
            'email' => 'raka@example.com',
        ]);

        $this->from('/login')
            ->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
        $this->assertSame('google-lain', $user->fresh()->google_id);
    }

    public function test_inactive_user_cannot_login_with_google(): void
    {
        $user = User::factory()->create([
            'email' => 'raka@example.com',
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->fakeGoogleUser([
            'id' => 'google-123',
            'email' => 'raka@example.com',
        ]);

        $this->get('/auth/google/callback?code=abc&state=valid')->assertRedirect('/login');

        $this->assertGuest();
        $this->assertNull($user->fresh()->google_id);
    }

    public function test_unverified_google_email_is_rejected_and_no_account_is_created(): void
    {
        $this->fakeGoogleUser([
            'id' => 'google-123',
            'email' => 'raka@example.com',
            'email_verified' => false,
        ]);

        $this->get('/auth/google/callback?code=abc&state=valid')->assertRedirect('/login');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'raka@example.com']);
    }

    public function test_cancelled_google_authentication_returns_to_login(): void
    {
        $this->get('/auth/google/callback?error=access_denied')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('dibatalkan', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_google_error_callback_is_rejected_with_clear_message(): void
    {
        $this->get('/auth/google/callback?error=server_error')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('menolak', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_callback_without_code_or_state_is_rejected(): void
    {
        $this->get('/auth/google/callback')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('tidak lengkap', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_invalid_oauth_state_is_rejected(): void
    {
        Socialite::shouldReceive('driver->user')
            ->once()
            ->andThrow(new InvalidStateException('invalid state'));

        $this->get('/auth/google/callback?code=abc&state=salah')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('kedaluwarsa', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_failed_google_callback_returns_to_login_without_crashing(): void
    {
        Socialite::shouldReceive('driver->user')
            ->once()
            ->andThrow(new \RuntimeException('token exchange failed'));

        $this->get('/auth/google/callback?code=abc&state=valid')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('gagal', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_callback_explains_when_google_is_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get('/auth/google/callback?code=abc&state=valid')
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString('belum dikonfigurasi', session('errors')->first('email'));
        $this->assertGuest();
    }

    public function test_google_redirect_url_uses_configured_callback_and_state(): void
    {
        config([
            'services.google.client_id' => 'test-client-id',
            'services.google.client_secret' => 'test-client-secret',
            'services.google.redirect' => 'https://edumindai.test/auth/google/callback',
        ]);

        $response = $this->get('/auth/google');

        $location = $response->headers->get('Location');

        $this->assertStringContainsString('https://accounts.google.com/', $location);
        $this->assertStringContainsString('client_id=test-client-id', $location);
        $this->assertStringContainsString('redirect_uri='.urlencode('https://edumindai.test/auth/google/callback'), $location);
        parse_str((string) parse_url((string) $location, PHP_URL_QUERY), $query);

        $this->assertNotEmpty($query['state'] ?? null);
        $this->assertSame('test-client-id', $query['client_id'] ?? null);
        $this->assertSame('https://edumindai.test/auth/google/callback', $query['redirect_uri'] ?? null);
        $this->assertStringContainsString('email', (string) ($query['scope'] ?? ''));
    }

    public function test_existing_google_user_logging_in_again_does_not_create_duplicate(): void
    {
        $user = User::factory()->create([
            'email' => 'raka@example.com',
            'google_id' => 'google-123',
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->fakeGoogleUser([
            'id' => 'google-123',
            'email' => 'Raka@Example.com',
            'name' => 'Raka Baru',
        ]);

        $this->get('/auth/google/callback?code=abc&state=valid')->assertRedirect('/dashboard');

        $this->assertSame(1, User::where('email', 'raka@example.com')->count());
        $this->assertSame(User::ROLE_SUPER_ADMIN, $user->refresh()->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_google_login_adds_google_id_to_password_account_and_keeps_password_login(): void
    {
        $user = User::factory()->create([
            'email' => 'raka@example.com',
            'password' => 'Password123!',
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->assertNull($user->google_id);

        $this->fakeGoogleUser(['id' => 'google-999', 'email' => 'raka@example.com']);

        $this->get('/auth/google/callback?code=abc&state=valid')->assertRedirect('/dashboard');

        $this->assertSame('google-999', $user->refresh()->google_id);

        $this->post('/logout');

        $this->post('/login', [
            'email' => 'raka@example.com',
            'password' => 'Password123!',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_google_users_are_never_granted_admin_role_automatically(): void
    {
        $this->fakeGoogleUser([
            'id' => 'google-admin-check',
            'email' => 'admin-baru@example.com',
        ]);

        $this->get('/auth/google/callback?code=abc&state=valid')->assertRedirect('/dashboard');

        $this->assertSame(User::ROLE_USER, User::where('email', 'admin-baru@example.com')->firstOrFail()->role);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function fakeGoogleUser(array $attributes): void
    {
        $attributes = array_merge([
            'id' => 'google-123',
            'name' => 'Pengguna Google',
            'email' => 'pengguna@example.com',
            'email_verified' => true,
            'avatar' => 'https://lh3.googleusercontent.com/a/avatar',
        ], $attributes);

        $user = (new SocialiteUser)->map([
            'id' => $attributes['id'],
            'name' => $attributes['name'],
            'email' => $attributes['email'],
            'avatar' => $attributes['avatar'],
            'email_verified' => $attributes['email_verified'],
        ]);

        $user->setRaw($attributes);

        Socialite::shouldReceive('driver->user')->andReturn($user);
    }
}
