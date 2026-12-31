<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function verificationUrl(User $user, ?string $hash = null): string
    {
        return URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            [
                'id' => $user->id,
                'hash' => $hash ?? sha1($user->getEmailForVerification()),
            ],
        );
    }

    public function test_registration_sends_verification_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Siswa Baru',
            'email' => 'siswabaru@example.com',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale123',
            'terms' => '1',
        ])->assertRedirect('/dashboard');

        $user = User::where('email', 'siswabaru@example.com')->firstOrFail();

        $this->assertNull($user->email_verified_at);
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_unverified_user_sees_notice_and_banner(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('Verifikasi Email')
            ->assertSee('Kirim Ulang Email Verifikasi')
            ->assertSee($user->email);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Email kamu belum diverifikasi');
    }

    public function test_verified_user_is_redirected_from_notice_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_unverified_user_can_resend_verification_email(): void
    {
        Notification::fake();

        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.send'))
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_signed_verification_link_verifies_email(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get($this->verificationUrl($user))
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('status', 'Email berhasil diverifikasi.');

        $this->assertNotNull($user->refresh()->email_verified_at);
        $this->assertTrue($user->hasVerifiedEmail());
    }

    public function test_invalid_hash_and_unsigned_link_are_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get($this->verificationUrl($user, sha1('wrong@example.com')))
            ->assertForbidden();

        $unsigned = route('verification.verify', [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)
            ->get($unsigned)
            ->assertForbidden();

        $this->assertNull($user->refresh()->email_verified_at);
    }

    public function test_verification_link_of_another_user_cannot_verify_own_email(): void
    {
        $user = User::factory()->unverified()->create();
        $other = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get($this->verificationUrl($other))
            ->assertForbidden();

        $this->assertNull($user->refresh()->email_verified_at);
        $this->assertNull($other->refresh()->email_verified_at);
    }

    public function test_changing_email_clears_verification_and_sends_new_link(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'lama@example.com',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'email' => 'baru@example.com',
        ])->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertSame('baru@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
        $this->assertFalse($user->hasVerifiedEmail());

        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_updating_name_without_changing_email_keeps_verification(): void
    {
        Notification::fake();

        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'tetap@example.com',
        ]);
        $verifiedAt = $user->email_verified_at;

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'tetap@example.com',
        ])->assertRedirect(route('profile'));

        $user->refresh();

        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue($verifiedAt->equalTo($user->email_verified_at));
        Notification::assertNothingSent();
    }

    public function test_guest_cannot_access_verification_routes(): void
    {
        $this->get(route('verification.notice'))->assertRedirect(route('login'));
        $this->post(route('verification.send'))->assertRedirect(route('login'));
    }
}
