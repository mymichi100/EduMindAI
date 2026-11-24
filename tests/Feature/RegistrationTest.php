<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Create Your Account')
            ->assertSee('Syarat');
    }

    public function test_new_user_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Buffy Summers',
            'email' => 'BUFFY@example.com',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale123',
            'terms' => '1',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/dashboard');
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'name' => 'Buffy Summers',
            'email' => 'buffy@example.com',
        ]);

        $user = User::where('email', 'buffy@example.com')->firstOrFail();

        $this->assertNotSame('Sunnyvale123', $user->password);
        $this->assertTrue(Hash::check('Sunnyvale123', $user->password));
    }

    public function test_registration_requires_name_and_valid_email(): void
    {
        $response = $this->post('/register', [
            'name' => '',
            'email' => 'bukan-email',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale123',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors(['name', 'email']);
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $response = $this->post('/register', [
            'name' => 'Buffy Summers',
            'email' => 'taken@example.com',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale123',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'Email ini sudah digunakan oleh akun lain.',
        ]);
        $this->assertGuest();
    }

    public function test_registration_requires_a_strong_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Buffy Summers',
            'email' => 'buffy@example.com',
            'password' => 'abcdefgh',
            'password_confirmation' => 'abcdefgh',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'buffy@example.com']);
    }

    public function test_password_confirmation_must_match(): void
    {
        $response = $this->post('/register', [
            'name' => 'Buffy Summers',
            'email' => 'buffy@example.com',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale124',
            'terms' => '1',
        ]);

        $response->assertSessionHasErrors([
            'password' => 'Konfirmasi password tidak cocok dengan password.',
        ]);
        $this->assertGuest();
    }

    public function test_terms_must_be_accepted(): void
    {
        $response = $this->post('/register', [
            'name' => 'Buffy Summers',
            'email' => 'buffy@example.com',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale123',
        ]);

        $response->assertSessionHasErrors('terms');
        $this->assertGuest();
    }
}
