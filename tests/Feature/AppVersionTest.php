<?php

namespace Tests\Feature;

use App\Support\ReleaseNotes;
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
