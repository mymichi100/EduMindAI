<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_can_be_rendered(): void
    {
        $user = User::factory()->create(['name' => 'Nama Awal']);

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Profil Saya')
            ->assertSee('Nama Awal');
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => '  Nama Baru  ',
            'email' => 'BARU@Example.com',
        ]);

        $response->assertRedirect(route('profile'));
        $response->assertSessionHas('status', 'Profil berhasil diperbarui.');

        $user->refresh();

        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);

        $this->actingAs($user)
            ->get(route('profile'))
            ->assertOk()
            ->assertSee('Nama Baru')
            ->assertSee('baru@example.com');
    }

    public function test_email_must_be_unique_to_another_user(): void
    {
        User::factory()->create(['email' => 'terpakai@example.com']);
        $user = User::factory()->create([
            'name' => 'Nama Awal',
            'email' => 'awal@example.com',
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'terpakai@example.com',
        ])->assertSessionHasErrors(['email' => 'Email ini sudah digunakan oleh akun lain.']);

        $user->refresh();
        $this->assertSame('Nama Awal', $user->name);
        $this->assertSame('awal@example.com', $user->email);
    }

    public function test_profile_update_validates_required_name_and_valid_email(): void
    {
        $user = User::factory()->create(['email' => 'awal@example.com']);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => '',
            'email' => 'bukan-email',
        ])->assertSessionHasErrors(['name', 'email']);

        $user->refresh();
        $this->assertSame('awal@example.com', $user->email);
    }

    public function test_profile_update_cannot_change_role_or_status(): void
    {
        $user = User::factory()->create([
            'role' => User::ROLE_USER,
            'status' => User::STATUS_ACTIVE,
            'email' => 'awal@example.com',
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Baru',
            'email' => 'baru@example.com',
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_INACTIVE,
        ])->assertRedirect(route('profile'));

        $user->refresh();
        $this->assertSame(User::ROLE_USER, $user->role);
        $this->assertSame(User::STATUS_ACTIVE, $user->status);
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
    }

    public function test_profile_update_only_changes_the_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Pengguna Satu',
            'email' => 'satu@example.com',
        ]);
        $other = User::factory()->create([
            'name' => 'Pengguna Dua',
            'email' => 'dua@example.com',
        ]);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Nama Diperbarui',
            'email' => 'satu-baru@example.com',
            'user_id' => $other->id,
            'id' => $other->id,
        ])->assertRedirect(route('profile'));

        $this->assertSame('Nama Diperbarui', $user->refresh()->name);
        $this->assertSame('satu-baru@example.com', $user->email);
        $this->assertSame('Pengguna Dua', $other->refresh()->name);
        $this->assertSame('dua@example.com', $other->email);
    }

    public function test_guest_cannot_update_profile(): void
    {
        $this->put(route('profile.update'), [
            'name' => 'Tamu',
            'email' => 'tamu@example.com',
        ])->assertRedirect('/login');
    }
}
