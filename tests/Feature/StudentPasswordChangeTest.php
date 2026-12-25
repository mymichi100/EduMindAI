<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StudentPasswordChangeTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_page_shows_password_and_verification_forms(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('settings'))
            ->assertOk()
            ->assertSee('Ganti Password')
            ->assertSee('Verifikasi Email')
            ->assertSee('Kirim Ulang Email Verifikasi');
    }

    public function test_student_can_change_own_password_with_current_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('PasswordLama1')]);
        $other = User::factory()->create(['password' => Hash::make('PasswordLain1')]);

        $response = $this->actingAs($user)->put(route('settings.password'), [
            'current_password' => 'PasswordLama1',
            'password' => 'PasswordBaru2',
            'password_confirmation' => 'PasswordBaru2',
        ]);

        $response->assertRedirect(route('settings'));
        $response->assertSessionHas('status', 'Password berhasil diganti.');
        $response->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('PasswordBaru2', $user->refresh()->password));
        $this->assertFalse(Hash::check('PasswordLama1', $user->password));
        $this->assertTrue(Hash::check('PasswordLain1', $other->refresh()->password));
    }

    public function test_new_password_is_never_shown_in_response(): void
    {
        $user = User::factory()->create(['password' => Hash::make('PasswordLama1')]);

        $this->actingAs($user)->put(route('settings.password'), [
            'current_password' => 'PasswordLama1',
            'password' => 'RahasiaSekali9',
            'password_confirmation' => 'RahasiaSekali9',
        ])->assertRedirect(route('settings'));

        $this->actingAs($user->refresh())
            ->get(route('settings'))
            ->assertOk()
            ->assertDontSee('RahasiaSekali9')
            ->assertDontSee($user->password);
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create(['password' => Hash::make('PasswordLama1')]);

        $this->actingAs($user)->put(route('settings.password'), [
            'current_password' => 'PasswordSalah1',
            'password' => 'PasswordBaru2',
            'password_confirmation' => 'PasswordBaru2',
        ])->assertSessionHasErrors([
            'current_password' => 'Password saat ini tidak sesuai.',
        ]);

        $this->assertTrue(Hash::check('PasswordLama1', $user->refresh()->password));
    }

    public function test_new_password_must_be_confirmed_strong_and_different(): void
    {
        $user = User::factory()->create(['password' => Hash::make('PasswordLama1')]);

        $this->actingAs($user)->put(route('settings.password'), [
            'current_password' => 'PasswordLama1',
            'password' => 'lemah',
            'password_confirmation' => 'berbeda',
        ])->assertSessionHasErrors(['password']);

        $this->actingAs($user)->put(route('settings.password'), [
            'current_password' => 'PasswordLama1',
            'password' => 'PasswordBaru2',
            'password_confirmation' => 'PasswordBeda2',
        ])->assertSessionHasErrors(['password']);

        $this->actingAs($user)->put(route('settings.password'), [
            'current_password' => 'PasswordLama1',
            'password' => 'PasswordLama1',
            'password_confirmation' => 'PasswordLama1',
        ])->assertSessionHasErrors(['password']);

        $this->assertTrue(Hash::check('PasswordLama1', $user->refresh()->password));
    }

    public function test_password_fields_are_required(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('settings.password'), [])
            ->assertSessionHasErrors(['current_password', 'password']);
    }

    public function test_guest_cannot_change_password(): void
    {
        $this->put(route('settings.password'), [
            'current_password' => 'password',
            'password' => 'PasswordBaru2',
            'password_confirmation' => 'PasswordBaru2',
        ])->assertRedirect(route('login'));
    }

    public function test_student_cannot_change_other_users_password_via_payload(): void
    {
        $user = User::factory()->create(['password' => Hash::make('PasswordLama1')]);
        $other = User::factory()->create(['password' => Hash::make('PasswordLain1')]);

        $this->actingAs($user)->put(route('settings.password'), [
            'user_id' => $other->id,
            'id' => $other->id,
            'current_password' => 'PasswordLama1',
            'password' => 'PasswordBaru2',
            'password_confirmation' => 'PasswordBaru2',
        ])->assertRedirect(route('settings'));

        $this->assertTrue(Hash::check('PasswordBaru2', $user->refresh()->password));
        $this->assertTrue(Hash::check('PasswordLain1', $other->refresh()->password));
    }
}
