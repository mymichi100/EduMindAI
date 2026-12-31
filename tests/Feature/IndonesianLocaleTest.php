<?php

namespace Tests\Feature;

use App\Models\LibraryMaterial;
use App\Models\User;
use App\Services\AiSummaryGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class IndonesianLocaleTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGeminiText(string $text): void
    {
        config()->set('services.gemini.key', 'test-key');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $text]]]]],
            ]),
        ]);
    }

    public function test_default_and_fallback_locale_are_indonesian(): void
    {
        $this->assertSame('id', config('app.locale'));
        $this->assertSame('id', config('app.fallback_locale'));

        $this->get('/login')
            ->assertOk()
            ->assertSee('Selamat Datang Kembali!')
            ->assertSee('Alamat Email')
            ->assertSee('Lupa password?')
            ->assertDontSee('Welcome Back!')
            ->assertDontSee('English');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat Akunmu')
            ->assertSee('Konfirmasi Password')
            ->assertDontSee('Create Account')
            ->assertDontSee('English');

        $this->get('/forgot-password')
            ->assertOk()
            ->assertSee('Lupa Password?')
            ->assertDontSee('Email Address');
    }

    public function test_legacy_english_preference_is_redirected_to_indonesian(): void
    {
        $response = $this->withUnencryptedCookie('edumind_locale', 'en')
            ->withSession(['locale' => 'en'])
            ->get('/login')
            ->assertOk()
            ->assertSee('Selamat Datang Kembali!');

        $this->assertSame('id', app()->getLocale());
        $response->assertSessionHas('locale', 'id');
        $response->assertCookie('edumind_locale', 'id');
    }

    public function test_settings_only_offers_indonesian_and_rejects_english(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('settings'))
            ->assertOk()
            ->assertSee('Pengaturan Bahasa')
            ->assertSee('Bahasa Indonesia')
            ->assertSee('Aktif saat ini')
            ->assertDontSee('English')
            ->assertDontSee('ID / EN')
            ->assertDontSee('value="en"', false)
            ->assertDontSee('settings/language', false);

        $this->actingAs($user)
            ->from(route('settings'))
            ->post(route('settings.language'), ['locale' => 'en'])
            ->assertSessionHasErrors(['locale' => 'Hanya Bahasa Indonesia yang tersedia.']);

        $this->assertSame('id', app()->getLocale());

        $this->actingAs($user)
            ->from(route('settings'))
            ->post(route('settings.language'), ['locale' => 'id'])
            ->assertRedirect(route('settings'))
            ->assertSessionHas('locale', 'id')
            ->assertCookie('edumind_locale', 'id')
            ->assertSessionMissing('errors');
    }

    public function test_default_validation_messages_are_in_indonesian(): void
    {
        $validator = Validator::make(['nama' => ''], ['nama' => 'required']);

        $this->assertSame('Nama wajib diisi.', $validator->errors()->first('nama'));
    }

    public function test_ai_tutor_is_instructed_to_always_answer_in_indonesian_even_for_english_questions(): void
    {
        $this->seed(\Database\Seeders\LibrarySeeder::class);
        $material = LibraryMaterial::query()->published()->with('chapter.subject')->orderBy('id')->firstOrFail();
        $user = User::factory()->create();
        $this->fakeGeminiText('Jawaban dalam Bahasa Indonesia.');

        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), [
                'action' => 'tanya',
                'question' => 'Please explain this material in English.',
            ])
            ->assertOk();

        Http::assertSent(function ($request): bool {
            $prompt = (string) ($request['contents'][0]['parts'][0]['text'] ?? '');

            return str_contains($prompt, 'Selalu jawab dalam Bahasa Indonesia')
                && str_contains($prompt, 'termasuk bila siswa bertanya dalam bahasa Inggris')
                && str_contains($prompt, 'wajib disertai penjelasan dalam Bahasa Indonesia');
        });
    }

    public function test_ai_summary_generator_is_instructed_to_write_in_indonesian(): void
    {
        $this->fakeGeminiText(json_encode([
            'summary' => 'Ringkasan.',
            'key_points' => ['Poin 1'],
            'concepts' => [['title' => 'Konsep', 'explanation' => 'Penjelasan.']],
            'terms' => [['term' => 'Istilah', 'definition' => 'Arti.']],
            'conclusion' => 'Kesimpulan.',
        ]));

        app(AiSummaryGenerator::class)->generate(
            'This is an English source material about basic algebra.',
            'Basic Algebra',
            'Matematika',
            'short',
        );

        Http::assertSent(function ($request): bool {
            $body = $request->body();

            return str_contains($body, 'Selalu tulis rangkuman')
                && str_contains($body, 'dalam Bahasa Indonesia')
                && str_contains($body, 'walaupun materi sumber memakai bahasa lain');
        });
    }
}
