<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibrarySubject;
use App\Models\MaterialProgress;
use App\Models\MaterialCategory;
use App\Models\StudyMaterial;
use App\Models\User;
use App\Models\UserPreference;
use App\Services\StudentLearningContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiPersonalizationTest extends TestCase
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

    private function fakeGeminiText(string $text = 'Jawaban personal dari Mindy.'): void
    {
        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [['content' => ['parts' => [['text' => $text]]]]],
            ]),
        ]);
    }

    private function category(string $name = 'Fisika'): MaterialCategory
    {
        return MaterialCategory::query()->create([
            'name' => $name,
            'slug' => strtolower($name),
            'description' => 'Kategori '.$name,
            'icon' => 'atom',
            'sort_order' => 1,
            'is_active' => true,
        ]);
    }

    private function libraryMaterial(): LibraryMaterial
    {
        $subject = LibrarySubject::query()->create([
            'name' => 'Fisika',
            'slug' => 'fisika',
            'description' => 'Materi Fisika.',
            'icon' => 'atom',
            'color' => 'brand',
            'sort_order' => 1,
            'is_published' => true,
            'content_version' => 1,
        ]);

        $chapter = LibraryChapter::query()->create([
            'library_subject_id' => $subject->id,
            'title' => 'Gerak Lurus',
            'slug' => 'gerak-lurus',
            'description' => 'Bab gerak lurus.',
            'sort_order' => 1,
            'is_published' => true,
            'content_version' => 1,
        ]);

        return LibraryMaterial::query()->create([
            'library_chapter_id' => $chapter->id,
            'title' => 'Jarak dan Perpindahan',
            'slug' => 'jarak-dan-perpindahan',
            'description' => 'Mengenal jarak dan perpindahan.',
            'content' => [
                'introduction' => 'Jarak adalah panjang lintasan, perpindahan adalah perubahan posisi.',
                'theory' => [['heading' => 'Pengertian', 'body' => 'Jarak tidak bergantung arah, perpindahan bergantung arah.']],
                'summary' => 'Jarak dan perpindahan berbeda.',
            ],
            'sort_order' => 1,
            'is_published' => true,
            'is_customized' => true,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function preference(User $user, array $overrides = []): UserPreference
    {
        return UserPreference::query()->create(array_merge([
            'user_id' => $user->id,
            'theme' => 'dark',
            'notify_study' => false,
            'notify_schedule' => false,
            'notify_activity' => false,
            'learning_subjects' => ['Fisika'],
            'learning_level' => 'sma',
            'learning_difficulty' => 'sulit',
            'explanation_style' => 'analogi',
            'reminder_enabled' => false,
            'reminder_timezone' => 'Asia/Jakarta',
        ], $overrides));
    }

    private function studyMaterial(User $user, MaterialCategory $category, string $title): StudyMaterial
    {
        return $user->studyMaterials()->create([
            'material_category_id' => $category->id,
            'title' => $title,
            'topic' => 'Gerak',
            'description' => 'Materi belajar milik sendiri.',
            'grade_level' => 'sma',
            'class_level' => 'Kelas 10',
            'depth' => 'standar',
            'content' => [
                'objectives' => ['Memahami gerak'],
                'sections' => [['heading' => 'Gerak', 'body' => 'Isi materi '.$title.'.']],
                'examples' => [],
                'applications' => [],
                'key_points' => [],
                'conclusion' => 'Kesimpulan.',
            ],
            'status' => 'siap',
        ]);
    }

    public function test_ai_assistant_prompt_uses_own_learning_preferences_and_history_without_sensitive_data(): void
    {
        $this->fakeGeminiText();

        $category = $this->category();
        $user = User::factory()->create([
            'name' => 'Nama Rahasia Pengguna',
            'email' => 'rahasia@example.com',
        ]);
        $this->preference($user);

        $ownMaterial = $this->studyMaterial($user, $category, 'Materi Fisika Milik Sendiri');
        MaterialProgress::query()->create([
            'user_id' => $user->id,
            'material_type' => 'ai',
            'material_id' => $ownMaterial->id,
            'status' => MaterialProgress::STATUS_COMPLETED,
            'progress' => 100,
            'last_viewed_at' => now(),
            'completed_at' => now(),
        ]);

        $other = User::factory()->create(['email' => 'oranglain@example.com']);
        $this->preference($other, [
            'learning_subjects' => ['Biologi'],
            'explanation_style' => 'ringkas',
        ]);
        $this->studyMaterial($other, $category, 'Materi Rahasia Pengguna Lain');

        $this->actingAs($user)
            ->postJson('/ai-assistant/messages', ['message' => 'Jelaskan gerak lurus.'])
            ->assertOk();

        Http::assertSent(function (Request $request) use ($user, $ownMaterial): bool {
            $body = $request->body();
            $system = (string) ($request['systemInstruction']['parts'][0]['text'] ?? '');

            return str_contains($system, 'SMA / SMK')
                && str_contains($system, 'Sulit')
                && str_contains($system, 'Analogi dan contoh sehari-hari')
                && str_contains($system, 'Fisika')
                && str_contains($system, 'Materi Fisika Milik Sendiri')
                && str_contains($system, 'selesai')
                && str_contains($system, 'Bahasa Indonesia')
                && ! str_contains($system, 'Materi Rahasia Pengguna Lain')
                && ! str_contains($system, 'Ringkas dan langsung ke inti')
                && ! str_contains($body, 'Materi Rahasia Pengguna Lain')
                && ! str_contains($body, 'oranglain@example.com')
                && ! str_contains($body, $user->email)
                && ! str_contains($body, $user->name)
                && ! str_contains($body, $user->password)
                && ! str_contains($body, 'test-secret-gemini-key')
                && ! str_contains($request->url(), 'key=')
                && $request->hasHeader('x-goog-api-key', 'test-secret-gemini-key')
                && $ownMaterial->user_id === $user->id;
        });
    }

    public function test_learning_context_is_isolated_per_account_and_handles_empty_data(): void
    {
        $context = app(StudentLearningContext::class);
        $category = $this->category();

        $first = User::factory()->create([
            'name' => 'Pengguna Pertama',
            'email' => 'pertama@example.com',
        ]);
        $this->preference($first);
        $this->studyMaterial($first, $category, 'Materi Khusus Pertama');

        $second = User::factory()->create([
            'name' => 'Pengguna Kedua',
            'email' => 'kedua@example.com',
        ]);
        $this->preference($second, [
            'learning_subjects' => ['Kimia'],
            'learning_level' => 'smp',
            'explanation_style' => 'mendalam',
        ]);
        $this->studyMaterial($second, $category, 'Materi Khusus Kedua');

        $firstBlock = $context->promptBlock($first);
        $secondBlock = $context->promptBlock($second);

        $this->assertStringContainsString('Materi Khusus Pertama', $firstBlock);
        $this->assertStringNotContainsString('Materi Khusus Kedua', $firstBlock);
        $this->assertStringNotContainsString($second->email, $firstBlock);
        $this->assertStringNotContainsString($first->email, $firstBlock);
        $this->assertStringNotContainsString($first->password, $firstBlock);

        $this->assertStringContainsString('Materi Khusus Kedua', $secondBlock);
        $this->assertStringContainsString('Kimia', $secondBlock);
        $this->assertStringContainsString('SMP', $secondBlock);
        $this->assertStringContainsString('Mendalam dan rinci', $secondBlock);
        $this->assertStringNotContainsString('Materi Khusus Pertama', $secondBlock);
        $this->assertStringNotContainsString($first->email, $secondBlock);

        $emptyUser = User::factory()->create();
        $data = $context->forUser($emptyUser);

        $this->assertSame('Belum diatur', $data['level']);
        $this->assertSame('Langkah demi langkah', $data['style']);
        $this->assertSame([], $data['subjects']);
        $this->assertSame([], $data['recent_materials']);
        $this->assertSame([], $data['recent_practice']);
        $this->assertStringContainsString('Belum ada riwayat materi', $context->promptBlock($emptyUser));
    }

    public function test_library_ai_tutor_uses_user_preferences_in_prompt(): void
    {
        $this->fakeGeminiText('Penjelasan sederhana.');

        $material = $this->libraryMaterial();
        $user = User::factory()->create();
        $this->preference($user, ['explanation_style' => 'ringkas']);

        $other = User::factory()->create();
        $this->preference($other, [
            'learning_subjects' => ['Biologi'],
            'explanation_style' => 'analogi',
        ]);

        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), ['action' => 'sederhana'])
            ->assertOk();

        Http::assertSent(function (Request $request) use ($material, $other): bool {
            $prompt = (string) ($request['contents'][0]['parts'][0]['text'] ?? '');

            return str_contains($prompt, $material->title)
                && str_contains($prompt, 'Ringkas dan langsung ke inti')
                && str_contains($prompt, 'Fisika')
                && str_contains($prompt, 'Bahasa Indonesia')
                && ! str_contains($prompt, 'Analogi dan contoh sehari-hari')
                && ! str_contains($prompt, $other->email);
        });
    }

    public function test_material_ai_summary_prompt_uses_user_preferences(): void
    {
        $this->fakeGeminiText('- Poin pertama');

        $category = $this->category();
        $user = User::factory()->create();
        $this->preference($user, ['explanation_style' => 'mendalam']);
        $material = $this->studyMaterial($user, $category, 'Materi Ringkasan Personal');

        $this->actingAs($user)
            ->post(route('materials.summary', ['ai', $material->id]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        Http::assertSent(function (Request $request): bool {
            $prompt = (string) ($request['contents'][0]['parts'][0]['text'] ?? '');

            return str_contains($prompt, 'Mendalam dan rinci')
                && str_contains($prompt, 'Materi Ringkasan Personal')
                && str_contains($prompt, 'Bahasa Indonesia');
        });
    }
}
