<?php

namespace Tests\Feature;

use App\Exceptions\AiServiceException;
use App\Services\GeminiClient;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeminiClientFallbackTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        config([
            'services.gemini.key' => 'test-gemini-key',
            'services.gemini.model' => 'gemini-3.5-flash-lite',
            'services.gemini.fallback_model' => 'gemini-3.1-flash-lite',
            'services.gemini.cooldown' => 120,
        ]);
    }

    public function test_primary_model_failure_falls_back_to_the_secondary_model(): void
    {
        $requests = [];

        Http::fake(function (Request $request) use (&$requests) {
            $requests[] = $request->url();

            if (str_contains($request->url(), 'gemini-3.5-flash-lite:generateContent')) {
                return Http::response(['error' => ['message' => 'high demand']], 503);
            }

            return Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Jawaban cadangan [[keyakinan:90]]']]],
                    'finishReason' => 'STOP',
                ]],
            ]);
        });

        $text = app(GeminiClient::class)->chat([
            ['role' => 'user', 'content' => 'Halo'],
        ], 'Kamu asisten belajar.');

        $this->assertSame('Jawaban cadangan [[keyakinan:90]]', $text);
        $this->assertCount(2, $requests);
        $this->assertStringContainsString('gemini-3.5-flash-lite:generateContent', $requests[0]);
        $this->assertStringContainsString('gemini-3.1-flash-lite:generateContent', $requests[1]);
    }

    public function test_model_that_failed_with_transient_status_is_skipped_during_cooldown(): void
    {
        $requests = [];

        Http::fake(function (Request $request) use (&$requests) {
            $requests[] = $request->url();

            if (str_contains($request->url(), 'gemini-3.5-flash-lite:generateContent')) {
                return Http::response(['error' => ['message' => 'overloaded']], 503);
            }

            return Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Jawaban cadangan.']]],
                    'finishReason' => 'STOP',
                ]],
            ]);
        });

        $client = app(GeminiClient::class);
        $turns = [['role' => 'user', 'content' => 'Halo']];

        $client->chat($turns, 'Sistem.');
        $client->chat($turns, 'Sistem.');

        $this->assertCount(3, $requests);
        $this->assertStringContainsString('gemini-3.5-flash-lite', $requests[0]);
        $this->assertStringContainsString('gemini-3.1-flash-lite', $requests[1]);
        $this->assertStringContainsString('gemini-3.1-flash-lite', $requests[2]);
    }

    public function test_explicit_model_request_does_not_fall_back(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response(['error' => ['message' => 'down']], 500),
        ]);

        try {
            app(GeminiClient::class)->chat(
                [['role' => 'user', 'content' => 'Halo']],
                'Sistem.',
                'gemini-3.5-flash-lite',
            );
            $this->fail('Seharusnya melempar AiServiceException.');
        } catch (AiServiceException $exception) {
            $this->assertSame(500, $exception->getCode());
        }

        Http::assertSentCount(1);
    }
}
