<?php

namespace Tests\Feature;

use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialCategory;
use App\Models\QuizSubject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class SensitiveFeatureVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.gemini.key' => 'test-secret-gemini-key',
            'services.gemini.model' => 'gemini-test-model',
        ]);
    }

    private function publishedMaterial(): LibraryMaterial
    {
        $subject = LibrarySubject::query()->create([
            'name' => 'Matematika',
            'slug' => 'matematika',
            'description' => 'Materi matematika.',
            'icon' => 'calculator',
            'color' => 'brand',
            'sort_order' => 1,
            'is_published' => true,
            'content_version' => 1,
        ]);

        $chapter = LibraryChapter::query()->create([
            'library_subject_id' => $subject->id,
            'title' => 'Aljabar',
            'slug' => 'aljabar',
            'description' => 'Bab aljabar.',
            'sort_order' => 1,
            'is_published' => true,
            'content_version' => 1,
        ]);

        return LibraryMaterial::query()->create([
            'library_chapter_id' => $chapter->id,
            'title' => 'Persamaan Linear',
            'slug' => 'persamaan-linear',
            'description' => 'Mengenal persamaan linear.',
            'content' => [
                'introduction' => 'Persamaan linear adalah persamaan berderajat satu.',
                'theory' => [['heading' => 'Bentuk umum', 'body' => 'ax + b = 0.']],
                'summary' => 'Persamaan linear berderajat satu.',
            ],
            'sort_order' => 1,
            'is_published' => true,
            'is_customized' => true,
        ]);
    }

    private function category(): MaterialCategory
    {
        return MaterialCategory::query()->create([
            'name' => 'Matematika',
            'slug' => 'matematika',
            'description' => 'Kategori matematika.',
            'icon' => 'calculator',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    private function subject(): QuizSubject
    {
        return QuizSubject::query()->create([
            'name' => 'Matematika',
            'slug' => 'matematika',
            'icon' => 'calculator',
            'color' => 'brand',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    public function test_unverified_student_cannot_use_ai_features_and_no_gemini_call_is_made(): void
    {
        Http::fake();

        $user = User::factory()->unverified()->create();
        $material = $this->publishedMaterial();
        $category = $this->category();
        $subject = $this->subject();
        $aiMaterial = $user->studyMaterials()->create([
            'material_category_id' => $category->id,
            'title' => 'Materi AI Uji',
            'topic' => 'Aljabar',
            'grade_level' => 'sma',
            'depth' => 'standar',
            'content' => ['sections' => [['heading' => 'Aljabar', 'body' => 'Isi aljabar.']]],
            'status' => 'siap',
        ]);

        $this->actingAs($user)
            ->postJson(route('ai-assistant.messages.send'), ['message' => 'Halo'])
            ->assertForbidden()
            ->assertJsonPath('verification_required', true)
            ->assertJsonStructure(['message', 'verify_url']);

        $this->actingAs($user)
            ->postJson(route('ai-assistant.messages.stream'), ['message' => 'Halo'])
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), ['action' => 'sederhana'])
            ->assertForbidden();

        $this->actingAs($user)
            ->postJson(route('materials.ask', ['ai', $aiMaterial->id]), ['question' => 'Apa itu aljabar?'])
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('materials.store'), [
                'material_category_id' => $category->id,
                'topic' => 'Aljabar',
                'grade_level' => 'sma',
                'depth' => 'standar',
            ])
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('warning');

        $this->actingAs($user)
            ->post(route('materials.summary', ['ai', $aiMaterial->id]))
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($user)
            ->post(route('materials.quiz', ['ai', $aiMaterial->id]))
            ->assertRedirect(route('verification.notice'));

        $this->actingAs($user)
            ->post(route('summaries.store'), [
                'material' => 'Isi materi uji.',
                'title' => 'Rangkuman Uji',
                'subject' => 'Matematika',
                'summary_length' => 'sedang',
            ])
            ->assertRedirect(route('verification.notice'));

        $conversation = $user->conversations()->create(['title' => 'Percakapan Uji']);

        $this->actingAs($user)
            ->postJson(route('ai-assistant.conversations.regenerate', $conversation))
            ->assertForbidden();

        Http::assertNothingSent();
        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_unverified_student_can_still_access_core_learning_pages(): void
    {
        $user = User::factory()->unverified()->create();
        $material = $this->publishedMaterial();

        $category = $this->category();
        $subject = $this->subject();
        $this->actingAs($user)->post(route('admin.materials.store'), [])->assertForbidden();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $this->actingAs($user)->get(route('materials.index'))->assertOk();
        $this->actingAs($user)->get(route('materials.create'))->assertOk();
        $this->actingAs($user)->get(route('library.index'))->assertOk();
        $this->actingAs($user)->get(route('library.material', $material))->assertOk();
        $this->actingAs($user)->get(route('library.history'))->assertOk();
        $this->actingAs($user)->get(route('quiz.index'))->assertOk();
        $this->actingAs($user)->get(route('profile'))->assertOk();
        $this->actingAs($user)->get(route('settings'))->assertOk();

        // Aksi belajar inti tetap diperbolehkan tanpa verifikasi email.
        $this->actingAs($user)
            ->post(route('library.material.progress', $material), ['status' => 'completed'])
            ->assertRedirect();
        $this->actingAs($user)
            ->post(route('library.material.favorite', $material))
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertSee('belum dikonfigurasi')
            ->assertDontSee('Kami telah mengirim');
    }

    public function test_verified_student_can_use_ai_assistant(): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => 'Halo dari Mindy.']]]]],
            ]),
        ]);

        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('ai-assistant.messages.send'), ['message' => 'Halo Mindy'])
            ->assertOk()
            ->assertJsonStructure([
                'conversation' => ['id', 'title'],
                'assistant_message' => ['id', 'role', 'content'],
            ]);

        Http::assertSentCount(1);
    }

    public function test_expired_verification_link_is_rejected_and_email_stays_unverified(): void
    {
        $user = User::factory()->unverified()->create();

        $expiredUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->subMinute(),
            ['id' => $user->id, 'hash' => sha1($user->email)],
        );

        $this->actingAs($user)
            ->get($expiredUrl)
            ->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
    }

    public function test_invalid_and_tampered_verification_links_are_rejected(): void
    {
        $user = User::factory()->unverified()->create();

        // Tautan tanpa signature valid.
        $this->actingAs($user)
            ->get(route('verification.verify', ['id' => $user->id, 'hash' => sha1($user->email)]))
            ->assertForbidden();

        // Hash salah.
        $badHashUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(10),
            ['id' => $user->id, 'hash' => sha1('salah@example.com')],
        );

        $this->actingAs($user)
            ->get($badHashUrl)
            ->assertForbidden();

        $this->assertNull($user->fresh()->email_verified_at);
    }
}
