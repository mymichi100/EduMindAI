<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_upload_a_profile_photo(): void
    {
        $this->post(route('profile.avatar'), [
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ])->assertRedirect('/login');
    }

    public function test_user_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('profile.avatar'), [
            'avatar' => UploadedFile::fake()->image('avatar.jpg', 400, 400),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $user->refresh();

        $this->assertNotNull($user->avatar_path);
        $this->assertStringStartsWith('avatars/', $user->avatar_path);
        Storage::disk('public')->assertExists($user->avatar_path);
    }

    public function test_replacing_a_profile_photo_deletes_the_previous_file(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['avatar_path' => 'avatars/old.jpg']);
        Storage::disk('public')->put('avatars/old.jpg', 'old');

        $this->actingAs($user)->post(route('profile.avatar'), [
            'avatar' => UploadedFile::fake()->image('new.png', 320, 320),
        ])->assertRedirect();

        $user->refresh();

        $this->assertNotSame('avatars/old.jpg', $user->avatar_path);
        Storage::disk('public')->assertMissing('avatars/old.jpg');
        Storage::disk('public')->assertExists($user->avatar_path);
    }

    public function test_profile_photo_must_be_a_supported_image_under_two_megabytes(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profile.avatar'), [
            'avatar' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_user_can_delete_their_profile_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['avatar_path' => 'avatars/avatar.jpg']);
        Storage::disk('public')->put('avatars/avatar.jpg', 'image');

        $this->actingAs($user)->delete(route('profile.avatar.destroy'))
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertNull($user->fresh()->avatar_path);
        Storage::disk('public')->assertMissing('avatars/avatar.jpg');
    }
}
