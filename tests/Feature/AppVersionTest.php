<?php

namespace Tests\Feature;

use App\Support\AppVersion;
use App\Support\ReleaseNotes;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class AppVersionTest extends TestCase
{
    public function test_version_endpoint_returns_version_and_release_notes(): void
    {
        $response = $this->get(route('app.version'))->assertOk();

        $response->assertJsonStructure([
            'version',
            'build',
            'commit',
            'released_at',
            'download_url',
            'notes' => [
                ['version', 'date', 'sections' => [['title', 'items']]],
            ],
        ]);

        $this->assertMatchesRegularExpression('/^\d+(\.\d+)+$/', $response->json('version'));
        $this->assertIsInt($response->json('build'));
        $this->assertNotEmpty($response->json('notes'));
    }

    public function test_manual_version_override_is_read_from_config(): void
    {
        config(['app.version' => '9.9.9', 'app.build' => 42]);
        Cache::flush();

        $info = AppVersion::info();

        $this->assertSame('9.9.9', $info['version']);
        $this->assertSame(42, $info['build']);
    }

    public function test_release_notes_are_read_from_the_changelog(): void
    {
        $notes = ReleaseNotes::all();

        $this->assertNotEmpty($notes);
        $this->assertArrayHasKey('version', $notes[0]);
        $this->assertArrayHasKey('date', $notes[0]);
        $this->assertNotEmpty($notes[0]['sections']);

        // Entri terbaru di CHANGELOG.md menjadi catatan pertama yang ditampilkan.
        $this->assertSame('1.0.2', ReleaseNotes::latest()['version']);
    }
}
