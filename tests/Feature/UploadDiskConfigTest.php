<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\UploadDisk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UploadDiskConfigTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_disk_defaults_to_local_public_disk(): void
    {
        $this->assertSame('public', config('filesystems.uploads_disk'));
        $this->assertSame('local', config('filesystems.disks.public.driver'));
        $this->assertSame('s3', config('filesystems.disks.s3.driver'));
        $this->assertArrayHasKey('endpoint', config('filesystems.disks.s3'));
        $this->assertArrayHasKey('url', config('filesystems.disks.s3'));
        $this->assertSame('public', UploadDisk::name());
    }

    public function test_upload_disk_can_be_switched_to_s3_disk(): void
    {
        Storage::fake('s3');
        config(['filesystems.uploads_disk' => 's3']);

        $this->assertSame('s3', UploadDisk::name());

        UploadDisk::disk()->put('library/contoh.txt', 'isi');

        Storage::disk('s3')->assertExists('library/contoh.txt');
        $this->assertSame('isi', UploadDisk::disk()->get('library/contoh.txt'));
    }

    public function test_avatar_can_be_served_from_s3_disk_without_local_path(): void
    {
        Storage::fake('s3');
        config(['filesystems.uploads_disk' => 's3']);

        Storage::disk('s3')->put('avatars/contoh.jpg', 'isi-gambar');
        $user = User::factory()->create(['avatar_path' => 'avatars/contoh.jpg']);

        $response = $this->get(route('profile.avatar.show', $user));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/jpeg');
        $this->assertSame('isi-gambar', $response->getContent());
    }
}
