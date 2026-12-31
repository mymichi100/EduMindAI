<?php

namespace Tests\Feature;

use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\MaterialSummary;
use App\Models\MaterialTutorMessage;
use App\Models\StudyMaterial;
use App\Models\StudyTask;
use App\Models\User;
use Database\Seeders\MaterialSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MaterialLearningTest extends TestCase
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

    /**
     * @param  array<string, mixed>  $payload
     */
    private function fakeGeminiJson(array $payload): void
    {
        $this->fakeGeminiText(json_encode($payload, JSON_UNESCAPED_UNICODE));
    }

    /**
     * @return array<string, mixed>
     */
    private function materialPayload(): array
    {
        return [
            'title' => 'Persamaan Kuadrat Dasar',
            'description' => 'Mengenal bentuk umum persamaan kuadrat.',
            'objectives' => ['Menjelaskan bentuk umum persamaan kuadrat'],
            'sections' => [
                ['heading' => 'Bentuk Umum', 'body' => 'Persamaan kuadrat memiliki bentuk ax^2 + bx + c = 0.'],
            ],
            'examples' => [
                ['question' => 'Tentukan akar dari x^2 - 4 = 0.', 'answer' => 'x = 2 atau x = -2.'],
            ],
            'applications' => ['Menghitung lintasan bola'],
            'key_points' => ['a tidak boleh nol'],
            'conclusion' => 'Persamaan kuadrat dapat diselesaikan dengan faktorisasi.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function quizPayload(int $count = 5): array
    {
        $questions = [];

        for ($index = 1; $index <= $count; $index++) {
            $questions[] = [
                'question' => 'Soal nomor '.$index.'?',
                'options' => ['Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D'],
                'answer_index' => 0,
                'explanation' => 'Jawaban A benar karena sesuai materi.',
            ];
        }

        return ['questions' => $questions];
    }

    private function generatedMaterial(User $user): StudyMaterial
    {
        return $user->studyMaterials()->create([
            'title' => 'Materi AI Rahasia',
            'topic' => 'Topik',
            'description' => 'Deskripsi',
            'grade_level' => 'sma',
            'class_level' => 'Kelas 10',
            'depth' => 'standar',
            'content' => [
                'objectives' => ['Tujuan'],
                'sections' => [['heading' => null, 'body' => 'Isi materi rahasia.']],
                'examples' => [],
                'applications' => [],
                'key_points' => [],
                'conclusion' => 'Kesimpulan.',
            ],
            'status' => 'siap',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('materials.index'))->assertRedirect('/login');
        $this->get(route('materials.create'))->assertRedirect('/login');
    }

    public function test_index_shows_categories_and_official_materials(): void
    {
        $this->seed(MaterialSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('materials.index'))
            ->assertOk()
            ->assertSee('Materi Belajar AI')
            ->assertSee('Matematika')
            ->assertSee('Persamaan Linear Dua Variabel')
            ->assertSee('Materi pilihan');
    }

    public function test_create_page_renders_ai_generator_form(): void
    {
        $this->seed(MaterialSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('materials.create'))
            ->assertOk()
            ->assertSee('Buat Materi dengan AI')
            ->assertSee('Kedalaman materi')
            ->assertSee('Matematika');
    }

    public function test_categories_have_all_requested_subjects(): void
    {
        $this->seed(MaterialSeeder::class);

        foreach (['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'Informatika', 'IPA', 'IPS', 'Pendidikan Pancasila', 'Sejarah', 'Fisika', 'Kimia', 'Biologi', 'Ekonomi', 'Produktif Kejuruan (SMK)'] as $name) {
            $this->assertDatabaseHas('material_categories', ['name' => $name, 'is_active' => true]);
        }
    }

    public function test_search_filters_official_materials(): void
    {
        $this->seed(MaterialSeeder::class);
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('materials.index', ['q' => 'Proklamasi']))
            ->assertOk()
            ->assertSee('Proklamasi Kemerdekaan Indonesia');

        $official = $response->viewData('official');
        $this->assertSame(1, $official->total());
        $this->assertSame('Proklamasi Kemerdekaan Indonesia', $official->first()['document']->title);
    }

    public function test_official_material_detail_can_be_opened(): void
    {
        $this->seed(MaterialSeeder::class);
        $user = User::factory()->create();
        $material = LearningMaterial::query()->firstOrFail();

        $this->actingAs($user)
            ->get(route('materials.show', ['materi', $material->slug]))
            ->assertOk()
            ->assertSee($material->title)
            ->assertSee('AI Tutor');

        $this->assertDatabaseHas('material_progress', [
            'user_id' => $user->id,
            'material_type' => 'materi',
            'material_id' => $material->id,
        ]);
    }

    public function test_user_can_generate_ai_material(): void
    {
        $this->seed(MaterialSeeder::class);
        $user = User::factory()->create();
        $category = MaterialCategory::query()->firstOrFail();
        $this->fakeGeminiJson($this->materialPayload());

        $response = $this->actingAs($user)->post(route('materials.store'), [
            'material_category_id' => $category->id,
            'topic' => 'Persamaan kuadrat',
            'grade_level' => 'sma',
            'class_level' => 'Kelas 10',
            'depth' => 'standar',
        ]);

        $material = StudyMaterial::query()->firstOrFail();

        $response->assertRedirect(route('materials.show', ['ai', $material->id]));
        $this->assertSame($user->id, $material->user_id);
        $this->assertSame('Persamaan Kuadrat Dasar', $material->title);
        $this->assertSame('Bentuk Umum', $material->content['sections'][0]['heading']);
    }

    public function test_generation_without_api_key_shows_friendly_error(): void
    {
        $this->seed(MaterialSeeder::class);
        $user = User::factory()->create();
        $category = MaterialCategory::query()->firstOrFail();
        config()->set('services.gemini.key', null);

        $this->actingAs($user)
            ->from(route('materials.create'))
            ->post(route('materials.store'), [
                'material_category_id' => $category->id,
                'topic' => 'Persamaan kuadrat',
                'grade_level' => 'sma',
                'depth' => 'standar',
            ])
            ->assertSessionHasErrors('topic');

        $this->assertDatabaseCount('study_materials', 0);
    }

    public function test_ai_material_is_private_to_its_owner(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $material = $this->generatedMaterial($owner);

        $this->actingAs($other)
            ->get(route('materials.show', ['ai', $material->id]))
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('materials.show', ['ai', $material->id]))
            ->assertOk()
            ->assertSee('Materi AI Rahasia');
    }

    public function test_favorite_can_be_toggled(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);

        $this->actingAs($user)
            ->post(route('materials.favorite', ['ai', $material->id]))
            ->assertRedirect();

        $this->assertDatabaseHas('material_favorites', [
            'user_id' => $user->id,
            'material_type' => 'ai',
            'material_id' => $material->id,
        ]);

        $this->actingAs($user)
            ->post(route('materials.favorite', ['ai', $material->id]))
            ->assertRedirect();

        $this->assertDatabaseCount('material_favorites', 0);
    }

    public function test_marking_material_complete_updates_progress_and_statistics(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);

        $this->actingAs($user)
            ->post(route('materials.progress', ['ai', $material->id]), ['status' => 'completed'])
            ->assertRedirect();

        $progress = MaterialProgress::query()->firstOrFail();
        $this->assertSame(MaterialProgress::STATUS_COMPLETED, $progress->status);
        $this->assertSame(100, $progress->progress);

        $this->actingAs($user)
            ->get(route('study-analytics'))
            ->assertOk()
            ->assertSee('Progres Materi Belajar');
    }

    public function test_summary_is_generated_and_saved_per_user(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);
        $this->fakeGeminiText("- Poin pertama\n- Poin kedua");

        $this->actingAs($user)
            ->post(route('materials.summary', ['ai', $material->id]))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('material_summaries', [
            'user_id' => $user->id,
            'material_type' => 'ai',
            'material_id' => $material->id,
        ]);
    }

    public function test_ai_tutor_answers_and_stores_conversation(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);
        $this->fakeGeminiText('Jawaban tutor dari konteks materi.');

        $this->actingAs($user)
            ->postJson(route('materials.ask', ['ai', $material->id]), ['question' => 'Jelaskan lebih sederhana'])
            ->assertOk()
            ->assertJson(['answer' => 'Jawaban tutor dari konteks materi.']);

        $this->assertSame(1, MaterialTutorMessage::query()->where('role', MaterialTutorMessage::ROLE_USER)->count());
        $this->assertSame(1, MaterialTutorMessage::query()->where('role', MaterialTutorMessage::ROLE_ASSISTANT)->count());
    }

    public function test_ai_tutor_reports_ai_failure_as_json(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);
        config()->set('services.gemini.key', null);

        $this->actingAs($user)
            ->postJson(route('materials.ask', ['ai', $material->id]), ['question' => 'Bantu saya'])
            ->assertStatus(503)
            ->assertJsonStructure(['message']);
    }

    public function test_ai_quiz_can_be_created_from_material(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);
        $this->fakeGeminiJson($this->quizPayload());

        $response = $this->actingAs($user)
            ->post(route('materials.quiz', ['ai', $material->id]));

        $attempt = $user->quizAttempts()->firstOrFail();

        $response->assertRedirect(route('quiz.attempt', $attempt));
        $this->assertSame(5, $attempt->question_count);
        $this->assertDatabaseCount('questions', 5);
        $this->assertDatabaseCount('question_options', 20);
    }

    public function test_material_can_be_added_to_study_planner(): void
    {
        $user = User::factory()->create();
        $material = $this->generatedMaterial($user);

        $this->actingAs($user)
            ->post(route('materials.planner', ['ai', $material->id]))
            ->assertRedirect();

        $task = StudyTask::query()->firstOrFail();
        $this->assertSame($user->id, $task->user_id);
        $this->assertStringContainsString('Materi AI Rahasia', $task->title);
    }

    public function test_other_users_cannot_favorite_or_summarize_someone_elses_material(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $material = $this->generatedMaterial($owner);

        $this->actingAs($other)
            ->post(route('materials.favorite', ['ai', $material->id]))
            ->assertNotFound();

        $this->actingAs($other)
            ->post(route('materials.summary', ['ai', $material->id]))
            ->assertNotFound();

        $this->assertSame(0, MaterialFavorite::query()->count());
        $this->assertSame(0, MaterialSummary::query()->count());
    }
}
