<?php

namespace Tests\Feature;

use App\Models\LibraryAttempt;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\LibraryQuestion;
use App\Models\LibrarySubject;
use App\Models\MaterialProgress;
use App\Models\MaterialTutorMessage;
use App\Models\User;
use App\Services\LibraryContentImporter;
use Database\Seeders\LibrarySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LibraryLearningTest extends TestCase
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

    private function superAdmin(): User
    {
        return User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function firstMaterial(): LibraryMaterial
    {
        $this->seed(LibrarySeeder::class);

        return LibraryMaterial::query()->published()
            ->with('chapter.subject')
            ->orderBy('id')
            ->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_from_library_pages(): void
    {
        $material = $this->firstMaterial();

        $this->get(route('library.index'))->assertRedirect('/login');
        $this->get(route('library.subject', $material->chapter->subject))->assertRedirect('/login');
        $this->get(route('library.material', $material))->assertRedirect('/login');
        $this->get(route('library.history'))->assertRedirect('/login');
    }

    public function test_seeder_is_idempotent_and_every_chapter_has_complete_content_and_questions(): void
    {
        $this->seed(LibrarySeeder::class);

        $counts = [
            LibrarySubject::count(),
            LibraryChapter::count(),
            LibraryMaterial::count(),
            LibraryQuestion::count(),
        ];

        $this->assertGreaterThan(0, $counts[0]);
        $this->assertGreaterThan(0, $counts[1]);
        $this->assertGreaterThan(0, $counts[3]);

        $this->seed(LibrarySeeder::class);

        $this->assertSame($counts, [
            LibrarySubject::count(),
            LibraryChapter::count(),
            LibraryMaterial::count(),
            LibraryQuestion::count(),
        ]);

        $requiredContent = [
            'objectives',
            'competencies',
            'introduction',
            'theory',
            'key_terms',
            'applications',
            'examples',
            'common_mistakes',
            'summary',
            'references',
        ];

        foreach (LibraryChapter::query()->with(['materials', 'questions'])->get() as $chapter) {
            $material = $chapter->materials()->firstOrFail();
            $content = $material->content();

            foreach ($requiredContent as $key) {
                $this->assertNotEmpty($content[$key] ?? null, "Bab {$chapter->title} tidak memiliki bagian {$key}.");
            }

            $this->assertNotEmpty($content['theory'][0]['heading'] ?? null);
            $this->assertNotEmpty($content['theory'][0]['body'] ?? null);

            $questions = $chapter->questions;

            $this->assertGreaterThanOrEqual(10, $questions->count(), "Bab {$chapter->title} memiliki kurang dari 10 soal.");

            foreach (array_keys(LibraryQuestion::TYPES) as $type) {
                $this->assertTrue($questions->contains('type', $type), "Bab {$chapter->title} tidak memiliki soal jenis {$type}.");
            }

            foreach ($questions as $question) {
                $this->assertNotEmpty($question->question);
                $this->assertNotEmpty($question->explanation, "Soal '{$question->question}' tidak memiliki pembahasan.");
                $this->assertTrue($question->correct_answer !== null && $question->correct_answer !== '', "Soal '{$question->question}' tidak memiliki kunci.");

                if ($question->type === LibraryQuestion::TYPE_MULTIPLE_CHOICE) {
                    $this->assertCount(4, $question->optionsList());
                    $this->assertNotNull($question->correctIndex());
                }
            }
        }
    }

    public function test_matematika_covers_all_fifteen_required_chapters(): void
    {
        $this->seed(LibrarySeeder::class);

        $subject = LibrarySubject::where('slug', 'matematika')->firstOrFail();
        $chapters = $subject->chapters()->orderBy('sort_order')->pluck('slug')->all();

        $this->assertSame([
            'bilangan-real-dan-operasi-hitung',
            'pecahan-desimal-dan-persentase',
            'perbandingan-dan-skala',
            'aljabar-dasar',
            'persamaan-linear-satu-variabel',
            'sistem-persamaan-linear-dua-variabel',
            'persamaan-dan-fungsi-kuadrat',
            'fungsi-dan-grafik',
            'eksponen-dan-logaritma',
            'barisan-dan-deret',
            'geometri-bidang-datar',
            'bangun-ruang',
            'trigonometri',
            'statistika',
            'peluang',
        ], $chapters);

        $this->assertSame(15, LibraryMaterial::whereHas('chapter', fn ($query) => $query->where('library_subject_id', $subject->id))->count());
        $this->assertSame(150, LibraryQuestion::whereHas('chapter', fn ($query) => $query->where('library_subject_id', $subject->id))->count());
    }

    public function test_index_subject_and_material_pages_work_and_search_finds_materials(): void
    {
        $material = $this->firstMaterial();
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('library.index'))
            ->assertOk()
            ->assertSee('Materi Belajar')
            ->assertSee('Matematika')
            ->assertSee('Pelajari');

        $this->actingAs($user)
            ->get(route('library.index', ['q' => 'Pecahan']))
            ->assertOk()
            ->assertSee('Hasil pencarian')
            ->assertSee('Pecahan, Desimal, dan Persentase');

        $this->actingAs($user)
            ->get(route('library.index', ['q' => 'tidakadapadalistini']))
            ->assertOk()
            ->assertSee('Materi tidak ditemukan');

        $this->actingAs($user)
            ->get(route('library.subject', $material->chapter->subject))
            ->assertOk()
            ->assertSee($material->chapter->subject->name)
            ->assertSee($material->chapter->title)
            ->assertSee('Kerjakan latihan');

        $this->actingAs($user)
            ->get(route('library.material', $material))
            ->assertOk()
            ->assertSee($material->title)
            ->assertSee('Tujuan pembelajaran')
            ->assertSee('Kompetensi yang akan diperoleh')
            ->assertSee('Materi pengantar')
            ->assertSee('Istilah penting')
            ->assertSee('Penerapan dalam kehidupan sehari-hari')
            ->assertSee('Contoh soal dan pembahasan')
            ->assertSee('Kesalahan umum yang sering dilakukan siswa')
            ->assertSee('Rangkuman')
            ->assertSee('Latihan soal dan evaluasi pemahaman')
            ->assertSee('Referensi dan sumber bacaan')
            ->assertSee('AI Tutor');

        $this->assertDatabaseHas('material_progress', [
            'user_id' => $user->id,
            'material_type' => 'library',
            'material_id' => $material->id,
            'status' => MaterialProgress::STATUS_IN_PROGRESS,
        ]);
    }

    public function test_progress_favorite_and_study_time_are_saved_per_user(): void
    {
        $material = $this->firstMaterial();
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)
            ->post(route('library.material.progress', $material), ['status' => 'completed'])
            ->assertRedirect();

        $progress = MaterialProgress::query()
            ->where('user_id', $user->id)
            ->where('material_type', 'library')
            ->where('material_id', $material->id)
            ->firstOrFail();

        $this->assertSame(MaterialProgress::STATUS_COMPLETED, $progress->status);
        $this->assertSame(100, $progress->progress);
        $this->assertNotNull($progress->completed_at);

        $this->actingAs($user)
            ->post(route('library.material.favorite', $material))
            ->assertRedirect();

        $this->assertDatabaseHas('material_favorites', [
            'user_id' => $user->id,
            'material_type' => 'library',
            'material_id' => $material->id,
        ]);

        $this->actingAs($user)
            ->postJson(route('library.material.time', $material), ['seconds' => 30])
            ->assertOk()
            ->assertJson(['added' => 30, 'total' => 30]);

        // Progres milik pengguna lain tidak ikut berubah.
        $this->actingAs($other)
            ->post(route('library.material.progress', $material), ['status' => 'completed'])
            ->assertRedirect();

        $this->assertSame(2, MaterialProgress::query()
            ->where('material_type', 'library')
            ->where('material_id', $material->id)
            ->distinct()
            ->count('user_id'));

        $this->assertDatabaseMissing('material_favorites', [
            'user_id' => $other->id,
            'material_type' => 'library',
            'material_id' => $material->id,
        ]);

        // Progres tetap sama saat login dari sesi/perangkat lain.
        $this->actingAs($user)
            ->get(route('library.material', $material))
            ->assertOk()
            ->assertSee('Materi sudah selesai dipelajari');
    }

    public function test_chapter_practice_grades_answers_saves_score_and_shows_explanations(): void
    {
        $material = $this->firstMaterial();
        $chapter = $material->chapter;
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('library.practice.start', $chapter))
            ->assertRedirect();

        $attempt = LibraryAttempt::query()->firstOrFail();
        $this->assertSame(LibraryAttempt::STATUS_IN_PROGRESS, $attempt->status);
        $this->assertSame($chapter->questions()->count(), $attempt->question_count);

        $ids = array_map('intval', $attempt->question_ids);
        $this->assertSame($ids, array_values(array_unique($ids)), 'Soal tidak boleh berulang dalam satu latihan.');

        $questions = LibraryQuestion::query()->whereIn('id', $ids)->get()->keyBy('id');

        $practice = $this->actingAs($user)->get(route('library.practice.show', $attempt))->assertOk();
        foreach ($questions as $question) {
            $practice->assertSee($question->question);
            $practice->assertDontSee($question->explanation, false);
        }
        $practice->assertDontSee('Jawaban benar');

        $answers = [];
        foreach ($ids as $id) {
            $question = $questions->get($id);
            $answers[$id] = match ($question->type) {
                LibraryQuestion::TYPE_MULTIPLE_CHOICE => (string) $question->correctIndex(),
                LibraryQuestion::TYPE_TRUE_FALSE => (string) $question->correct_answer,
                LibraryQuestion::TYPE_SHORT_ANSWER => explode('|', (string) $question->correct_answer)[0],
                default => (string) $question->correct_answer,
            };
        }

        $this->actingAs($user)
            ->post(route('library.practice.submit', $attempt), ['answers' => $answers])
            ->assertRedirect(route('library.practice.result', $attempt));

        $attempt->refresh();

        $this->assertSame(LibraryAttempt::STATUS_COMPLETED, $attempt->status);
        $this->assertSame($attempt->question_count, $attempt->correct_count);
        $this->assertSame(100, $attempt->score);
        $this->assertCount($attempt->question_count, $attempt->details);
        $this->assertNotNull($attempt->completed_at);
        $this->assertNotNull($attempt->duration_seconds);

        // Nilai minimal 60 menandai materi bab selesai.
        $this->assertDatabaseHas('material_progress', [
            'user_id' => $user->id,
            'material_type' => 'library',
            'material_id' => $material->id,
            'status' => MaterialProgress::STATUS_COMPLETED,
        ]);

        $result = $this->actingAs($user)
            ->get(route('library.practice.result', $attempt))
            ->assertOk()
            ->assertSee('Pembahasan jawaban')
            ->assertSee('Nilai akhir')
            ->assertSee($questions->first()->explanation, false)
            ->assertSee('Contoh jawaban');

        $result->assertSee('Rincian per jenis soal');

        // Kirim ulang tidak mengubah nilai.
        $this->actingAs($user)
            ->post(route('library.practice.submit', $attempt), ['answers' => []])
            ->assertRedirect(route('library.practice.result', $attempt));

        $this->assertSame(100, $attempt->refresh()->score);

        $this->actingAs($user)
            ->get(route('library.history'))
            ->assertOk()
            ->assertSee('Riwayat Latihan')
            ->assertSee($chapter->title)
            ->assertSee('100');

        $other = User::factory()->create();
        $this->actingAs($other)->get(route('library.practice.show', $attempt))->assertNotFound();
        $this->actingAs($other)->post(route('library.practice.submit', $attempt), [])->assertNotFound();
        $this->actingAs($other)->get(route('library.practice.result', $attempt))->assertNotFound();
    }

    public function test_wrong_answers_are_explained_on_the_result_page(): void
    {
        $material = $this->firstMaterial();
        $chapter = $material->chapter;
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('library.practice.start', $chapter));

        $attempt = LibraryAttempt::query()->firstOrFail();
        $ids = array_map('intval', $attempt->question_ids);
        $questions = LibraryQuestion::query()->whereIn('id', $ids)->get()->keyBy('id');

        // Jawab salah satu soal pilihan ganda, biarkan sisanya kosong.
        $answers = [];
        $target = null;
        foreach ($ids as $id) {
            $question = $questions->get($id);
            if ($target === null && $question->type === LibraryQuestion::TYPE_MULTIPLE_CHOICE) {
                $wrongIndex = ($question->correctIndex() + 1) % 4;
                $answers[$id] = (string) $wrongIndex;
                $target = $question;
            }
        }

        $this->actingAs($user)->post(route('library.practice.submit', $attempt), ['answers' => $answers]);
        $attempt->refresh();

        $this->assertSame(0, $attempt->score);
        $this->assertSame(0, $attempt->correct_count);

        $this->actingAs($user)
            ->get(route('library.practice.result', $attempt))
            ->assertOk()
            ->assertSee('Belum tepat')
            ->assertSee($target->explanation, false)
            ->assertSee('Kunci');
    }

    public function test_ai_tutor_uses_material_context_and_saves_conversation(): void
    {
        $material = $this->firstMaterial();
        $user = User::factory()->create();
        $this->fakeGeminiText('Penjelasan sederhana dari materi.');

        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), [
                'action' => 'sederhana',
            ])
            ->assertOk()
            ->assertJson(['answer' => 'Penjelasan sederhana dari materi.']);

        $this->assertSame(2, MaterialTutorMessage::query()
            ->where('user_id', $user->id)
            ->where('material_type', 'library')
            ->where('material_id', $material->id)
            ->count());

        Http::assertSent(function ($request) use ($material): bool {
            $prompt = (string) ($request['contents'][0]['parts'][0]['text'] ?? '');

            return str_contains($prompt, $material->title)
                && str_contains($prompt, 'HANYA informasi yang ada pada isi materi')
                && str_contains($prompt, 'Isi materi yang sedang dipelajari siswa');
        });

        // Aksi "tanya" wajib menyertakan pertanyaan.
        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), ['action' => 'tanya'])
            ->assertStatus(422);
    }

    public function test_ai_tutor_reports_missing_key_and_recommends_real_next_materials(): void
    {
        $material = $this->firstMaterial();
        $user = User::factory()->create();
        config()->set('services.gemini.key', null);

        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), [
                'action' => 'tanya',
                'question' => 'Apa itu bilangan irasional?',
            ])
            ->assertStatus(503)
            ->assertJsonStructure(['message']);

        // Rekomendasi tidak perlu AI dan selalu berasal dari database.
        $response = $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), ['action' => 'lanjutan'])
            ->assertOk();

        $nextMaterial = LibraryMaterial::query()
            ->published()
            ->where('id', '!=', $material->id)
            ->orderBy('id')
            ->take(3)
            ->get();

        foreach ($nextMaterial as $item) {
            $this->assertStringContainsString($item->title, (string) $response->json('answer'));
        }
    }

    public function test_ai_summary_is_saved_to_the_account(): void
    {
        $material = $this->firstMaterial();
        $user = User::factory()->create();
        $this->fakeGeminiText("- Poin pertama\n- Poin kedua");

        $this->actingAs($user)
            ->postJson(route('library.material.tutor', $material), ['action' => 'ringkasan'])
            ->assertOk();

        $this->assertDatabaseHas('material_summaries', [
            'user_id' => $user->id,
            'material_type' => 'library',
            'material_id' => $material->id,
        ]);
    }

    public function test_unpublished_content_is_hidden_from_students(): void
    {
        $material = $this->firstMaterial();
        $user = User::factory()->create();

        $material->update(['is_published' => false]);

        $this->actingAs($user)->get(route('library.material', $material))->assertNotFound();
        $this->actingAs($user)
            ->get(route('library.subject', $material->chapter->subject))
            ->assertOk()
            ->assertDontSee(route('library.material', $material), false);

        $material->update(['is_published' => true]);
        $material->chapter->update(['is_published' => false]);

        $this->actingAs($user)->get(route('library.material', $material))->assertNotFound();
    }

    public function test_only_super_admin_can_access_library_management(): void
    {
        $this->get(route('admin.library.subjects.index'))->assertRedirect('/login');

        $this->actingAs(User::factory()->create(['role' => User::ROLE_USER, 'status' => User::STATUS_ACTIVE]))
            ->get(route('admin.library.subjects.index'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create(['role' => User::ROLE_ADMIN, 'status' => User::STATUS_ACTIVE]))
            ->get(route('admin.library.subjects.index'))
            ->assertForbidden();

        $this->actingAs($this->superAdmin())
            ->get(route('admin.library.subjects.index'))
            ->assertOk()
            ->assertSee('Perpustakaan Materi');
    }

    public function test_super_admin_can_manage_subjects_chapters_materials_and_questions(): void
    {
        Storage::fake('public');
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get(route('admin.library.subjects.create'))->assertOk();

        $this->actingAs($admin)->post(route('admin.library.subjects.store'), [
            'name' => 'Geografi',
            'description' => 'Materi geografi SMA.',
            'icon' => 'globe-2',
            'sort_order' => 5,
            'is_published' => '1',
        ])->assertRedirect(route('admin.library.subjects.index'));

        $subject = LibrarySubject::where('slug', 'geografi')->firstOrFail();
        $this->assertTrue($subject->is_published);

        $this->actingAs($admin)->get(route('admin.library.subjects.edit', $subject))->assertOk();
        $this->actingAs($admin)->put(route('admin.library.subjects.update', $subject), [
            'name' => 'Geografi Indonesia',
            'description' => 'Materi geografi Indonesia.',
            'icon' => 'globe-2',
            'sort_order' => 6,
            'is_published' => '0',
        ])->assertRedirect(route('admin.library.subjects.index'));

        $this->assertFalse($subject->refresh()->is_published);
        $this->assertSame('Geografi Indonesia', $subject->name);

        $this->actingAs($admin)->get(route('admin.library.chapters.index', $subject))->assertOk()->assertSee('Daftar Bab');
        $this->actingAs($admin)->get(route('admin.library.chapters.create', $subject))->assertOk();

        $this->actingAs($admin)->post(route('admin.library.chapters.store', $subject), [
            'title' => 'Peta dan Pemetaan',
            'description' => 'Dasar membaca peta.',
            'sort_order' => 1,
            'is_published' => '1',
        ])->assertRedirect();

        $chapter = LibraryChapter::where('slug', 'peta-dan-pemetaan')->firstOrFail();

        $this->actingAs($admin)->get(route('admin.library.chapters.show', $chapter))->assertOk()->assertSee('Peta dan Pemetaan');
        $this->actingAs($admin)->get(route('admin.library.chapters.edit', $chapter))->assertOk();

        $this->actingAs($admin)->put(route('admin.library.chapters.update', $chapter), [
            'title' => 'Peta dan Pemetaan Dasar',
            'description' => 'Deskripsi diperbarui.',
            'sort_order' => 2,
            'is_published' => '1',
        ])->assertRedirect(route('admin.library.chapters.show', $chapter));

        $this->assertSame('Peta dan Pemetaan Dasar', $chapter->refresh()->title);

        $this->actingAs($admin)->get(route('admin.library.materials.create', $chapter))->assertOk();

        $this->actingAs($admin)->post(route('admin.library.materials.store', $chapter), [
            'title' => 'Membaca Skala Peta',
            'description' => 'Cara menghitung jarak sebenarnya.',
            'sort_order' => 1,
            'is_published' => '1',
            'objectives' => "Menghitung jarak sebenarnya\nMembaca skala peta",
            'competencies' => 'Menggunakan skala pada peta',
            'introduction' => 'Pengantar materi skala peta.',
            'theory' => "## Pengertian Skala\nSkala adalah perbandingan jarak gambar dan jarak sebenarnya.\n\n## Menghitung Jarak\nJarak sebenarnya = jarak peta x penyebut skala.",
            'key_terms' => "Skala: perbandingan jarak gambar dengan jarak sebenarnya",
            'applications' => 'Membaca peta jalan',
            'examples' => "Soal: Peta skala 1:100.000, jarak 2 cm. Berapa jarak sebenarnya?\nPembahasan: 2 x 100.000 = 200.000 cm = 2 km.\n---\nSoal: Jarak sebenarnya 6 km, skala 1:300.000. Berapa jarak peta?\nPembahasan: 600.000 cm : 300.000 = 2 cm.",
            'common_mistakes' => 'Lupa menyamakan satuan',
            'summary' => 'Skala menghubungkan jarak peta dan jarak sebenarnya.',
            'references' => 'Buku Geografi SMA Kemendikbudristek',
            'image' => UploadedFile::fake()->createWithContent('peta.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=')),
        ])->assertRedirect(route('admin.library.chapters.show', $chapter));

        $material = LibraryMaterial::where('title', 'Membaca Skala Peta')->firstOrFail();

        $this->assertTrue($material->is_customized);
        $this->assertCount(2, $material->objectives());
        $this->assertCount(2, $material->theory());
        $this->assertSame('Pengertian Skala', $material->theory()[0]['heading']);
        $this->assertCount(2, $material->examples());
        $this->assertSame('Skala', $material->keyTerms()[0]['term']);
        $this->assertNotNull($material->image_path);
        Storage::disk('public')->assertExists($material->image_path);

        $this->actingAs($admin)->get(route('admin.library.materials.edit', $material))->assertOk()->assertSee('Membaca Skala Peta');

        $this->actingAs($admin)->put(route('admin.library.materials.update', $material), [
            'title' => 'Membaca Skala Peta (Revisi)',
            'description' => 'Deskripsi revisi.',
            'sort_order' => 3,
            'is_published' => '0',
            'objectives' => 'Tujuan revisi',
            'theory' => "## Revisi Teori\nIsi teori revisi.",
            'summary' => 'Rangkuman revisi.',
        ])->assertRedirect(route('admin.library.chapters.show', $chapter));

        $material->refresh();
        $this->assertSame('Membaca Skala Peta (Revisi)', $material->title);
        $this->assertFalse($material->is_published);
        $this->assertSame('Revisi Teori', $material->theory()[0]['heading']);

        // Materi yang disembunyikan tidak bisa dibuka siswa.
        $this->actingAs(User::factory()->create())
            ->get(route('library.material', $material))
            ->assertNotFound();

        // Soal pilihan ganda.
        $this->actingAs($admin)->get(route('admin.library.questions.create', $chapter))->assertOk()->assertSee('Tambah Soal Latihan');

        $this->actingAs($admin)->post(route('admin.library.questions.store', $chapter), [
            'type' => LibraryQuestion::TYPE_MULTIPLE_CHOICE,
            'question' => 'Skala 1 : 100.000 berarti 1 cm mewakili ... km.',
            'options' => ['0,1', '1', '10', '100'],
            'correct_answer' => 1,
            'explanation' => '1 cm = 100.000 cm = 1 km.',
        ])->assertRedirect(route('admin.library.chapters.show', $chapter));

        $mc = $chapter->questions()->latest('id')->firstOrFail();
        $this->assertCount(4, $mc->optionsList());
        $this->assertSame(1, $mc->correctIndex());

        // Soal benar/salah.
        $this->actingAs($admin)->post(route('admin.library.questions.store', $chapter), [
            'type' => LibraryQuestion::TYPE_TRUE_FALSE,
            'question' => 'Skala 1 : 50.000 lebih besar daripada skala 1 : 100.000.',
            'correct_answer' => 'benar',
            'explanation' => 'Penyebut lebih kecil berarti skala lebih besar.',
        ])->assertRedirect();

        // Soal isian singkat.
        $this->actingAs($admin)->post(route('admin.library.questions.store', $chapter), [
            'type' => LibraryQuestion::TYPE_SHORT_ANSWER,
            'question' => 'Jarak sebenarnya 5 km, skala 1 : 500.000. Jarak peta dalam cm adalah ...',
            'correct_answer' => '1|satu',
            'explanation' => '500.000 cm : 500.000 = 1 cm.',
        ])->assertRedirect();

        // Soal uraian.
        $this->actingAs($admin)->post(route('admin.library.questions.store', $chapter), [
            'type' => LibraryQuestion::TYPE_ESSAY,
            'question' => 'Jelaskan cara menghitung jarak sebenarnya dari peta berskala.',
            'correct_answer' => 'Kalikan jarak pada peta dengan penyebut skala, lalu ubah satuannya.',
            'explanation' => 'Skala menyatakan perbandingan jarak.',
        ])->assertRedirect();

        $this->assertSame(4, $chapter->questions()->count());

        $this->actingAs($admin)->get(route('admin.library.questions.edit', $mc))->assertOk();

        $this->actingAs($admin)->put(route('admin.library.questions.update', $mc), [
            'type' => LibraryQuestion::TYPE_MULTIPLE_CHOICE,
            'question' => 'Skala 1 : 100.000 berarti 1 cm mewakili ... km. (revisi)',
            'options' => ['0,1', '1', '10', '100'],
            'correct_answer' => 1,
            'explanation' => '1 cm = 100.000 cm = 1 km.',
        ])->assertRedirect(route('admin.library.chapters.show', $chapter));

        $this->assertStringContainsString('(revisi)', $mc->refresh()->question);

        // Validasi pilihan ganda.
        $this->actingAs($admin)->post(route('admin.library.questions.store', $chapter), [
            'type' => LibraryQuestion::TYPE_MULTIPLE_CHOICE,
            'question' => 'Soal tanpa opsi lengkap?',
            'options' => ['A', 'B'],
        ])->assertSessionHasErrors(['options', 'correct_answer']);

        $this->actingAs($admin)->patch(route('admin.library.materials.publish', $material))->assertRedirect();
        $this->assertTrue($material->refresh()->is_published);
        $this->actingAs($admin)->patch(route('admin.library.materials.publish', $material))->assertRedirect();
        $this->assertFalse($material->refresh()->is_published);

        $this->actingAs($admin)->delete(route('admin.library.questions.destroy', $mc))->assertRedirect();
        $this->assertDatabaseMissing('library_questions', ['id' => $mc->id]);

        $path = $material->image_path;
        $this->actingAs($admin)->delete(route('admin.library.materials.destroy', $material))->assertRedirect();
        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseMissing('library_materials', ['id' => $material->id]);

        $this->actingAs($admin)->delete(route('admin.library.chapters.destroy', $chapter))->assertRedirect();
        $this->assertDatabaseMissing('library_chapters', ['id' => $chapter->id]);

        $this->actingAs($admin)->delete(route('admin.library.subjects.destroy', $subject))->assertRedirect();
        $this->assertDatabaseMissing('library_subjects', ['id' => $subject->id]);
    }

    public function test_all_eight_subjects_have_default_materials_with_questions_in_fresh_database(): void
    {
        $this->seed(LibrarySeeder::class);

        $expectedSlugs = [
            'matematika',
            'bahasa-indonesia',
            'bahasa-inggris',
            'informatika',
            'ipa',
            'sejarah',
            'ekonomi',
            'produktif-kejuruan-smk',
        ];

        foreach ($expectedSlugs as $slug) {
            $subject = LibrarySubject::query()
                ->where('slug', $slug)
                ->where('is_published', true)
                ->first();

            $this->assertNotNull($subject, "Mapel {$slug} tidak tersedia pada instalasi baru.");

            $chapters = $subject->chapters()->where('is_published', true)->with(['materials', 'questions'])->get();

            $this->assertGreaterThanOrEqual(1, $chapters->count(), "Mapel {$slug} tidak memiliki bab terbit.");

            foreach ($chapters as $chapter) {
                $this->assertTrue(
                    $chapter->materials->contains(fn (LibraryMaterial $material): bool => $material->is_published),
                    "Bab {$chapter->title} pada mapel {$slug} tidak memiliki materi terbit.",
                );
                $this->assertGreaterThanOrEqual(10, $chapter->questions->count(), "Bab {$chapter->title} pada mapel {$slug} memiliki kurang dari 10 soal.");
            }
        }
    }

    public function test_importer_adds_default_chapters_to_existing_legacy_subject_without_overwriting_legacy_material(): void
    {
        $legacySubject = LibrarySubject::create([
            'name' => 'Bahasa Indonesia',
            'slug' => 'bahasa-indonesia',
            'description' => 'Mapel lama.',
            'icon' => 'book-open',
            'color' => 'brand',
            'sort_order' => 2,
            'is_published' => true,
            'source_key' => null,
            'is_customized' => true,
        ]);

        $legacyChapter = LibraryChapter::create([
            'library_subject_id' => $legacySubject->id,
            'title' => 'Materi Umum',
            'slug' => 'materi-umum',
            'description' => 'Materi lama.',
            'sort_order' => 100,
            'is_published' => true,
            'source_key' => null,
            'is_customized' => true,
        ]);

        $legacyMaterial = LibraryMaterial::create([
            'library_chapter_id' => $legacyChapter->id,
            'title' => 'Struktur dan Ciri Teks Argumentasi',
            'slug' => 'struktur-dan-ciri-teks-argumentasi',
            'description' => 'Materi lama.',
            'content' => ['introduction' => 'Isi materi lama.', 'theory' => [['heading' => 'Pembahasan 1', 'body' => 'Isi lama.']]],
            'sort_order' => 1,
            'is_published' => true,
            'source_key' => 'legacy-learning-material-2',
            'is_customized' => true,
        ]);

        $this->seed(LibrarySeeder::class);

        $legacySubject->refresh();
        $this->assertSame('bahasa-indonesia', $legacySubject->source_key);
        $this->assertSame('Mapel lama.', $legacySubject->description);
        $this->assertDatabaseHas('library_materials', [
            'id' => $legacyMaterial->id,
            'title' => 'Struktur dan Ciri Teks Argumentasi',
            'source_key' => 'legacy-learning-material-2',
            'is_customized' => true,
        ]);

        $chapters = $legacySubject->chapters()->pluck('slug')->all();
        $this->assertContains('materi-umum', $chapters);
        $this->assertContains('teks-argumentasi', $chapters);
        $this->assertContains('teks-eksposisi', $chapters);
        $this->assertDatabaseHas('library_chapters', [
            'source_key' => 'bahasa-indonesia/teks-argumentasi',
            'title' => 'Teks Argumentasi',
        ]);
    }

    public function test_importer_does_not_overwrite_admin_edits_and_never_deletes_content(): void
    {
        $importer = app(LibraryContentImporter::class);

        $makeContent = fn (string $summary, string $materialTitle): array => [
            'slug' => 'uji-impor',
            'name' => 'Mapel Uji',
            'description' => 'Mapel untuk pengujian impor.',
            'icon' => 'book-open',
            'version' => 1,
            'chapters' => [
                [
                    'slug' => 'bab-uji',
                    'title' => 'Bab Uji',
                    'description' => 'Bab pertama.',
                    'version' => 1,
                    'content' => [
                        'objectives' => ['Tujuan'],
                        'competencies' => ['Kompetensi'],
                        'introduction' => 'Pengantar.',
                        'theory' => [['heading' => 'Teori', 'body' => 'Isi teori.']],
                        'key_terms' => [['term' => 'Istilah', 'definition' => 'Definisi']],
                        'applications' => ['Penerapan'],
                        'examples' => [['question' => 'Soal', 'answer' => 'Jawaban']],
                        'common_mistakes' => ['Kesalahan'],
                        'summary' => $summary,
                        'references' => ['Referensi'],
                    ],
                    'questions' => [
                        [
                            'type' => 'pilihan_ganda',
                            'question' => 'Soal uji?',
                            'options' => ['A', 'B', 'C', 'D'],
                            'correct_answer' => '0',
                            'explanation' => 'Pembahasan.',
                        ],
                    ],
                ],
            ],
        ];

        $first = $makeContent('Rangkuman versi 1', 'Materi Uji');
        $importer->importSubject($first);

        $subject = LibrarySubject::where('source_key', 'uji-impor')->firstOrFail();
        $chapter = LibraryChapter::where('source_key', 'uji-impor/bab-uji')->firstOrFail();
        $material = LibraryMaterial::where('source_key', 'uji-impor/bab-uji/materi-utama')->firstOrFail();

        // Admin mengedit materi dan menyembunyikannya.
        $material->update([
            'title' => 'Judul Editan Admin',
            'content' => array_merge($material->content, ['summary' => 'Rangkuman editan admin']),
            'is_published' => false,
            'is_customized' => true,
            'content_version' => 1,
        ]);

        // Impor ulang versi yang sama: tidak ada duplikasi dan editan aman.
        $importer->importSubject($first);

        $this->assertSame(1, LibrarySubject::count());
        $this->assertSame(1, LibraryChapter::count());
        $this->assertSame(1, LibraryMaterial::count());
        $this->assertSame(1, LibraryQuestion::count());
        $this->assertSame('Judul Editan Admin', $material->refresh()->title);
        $this->assertSame('Rangkuman editan admin', $material->content['summary']);
        $this->assertFalse($material->is_published);

        // Versi baru menambah bab baru dan memperbarui bab yang tidak diedit admin.
        $versionTwo = $makeContent('Rangkuman versi 2', 'Materi Uji');
        $versionTwo['version'] = 2;
        $versionTwo['chapters'][0]['version'] = 2;
        $versionTwo['chapters'][0]['title'] = 'Bab Uji Diperbarui';
        $versionTwo['chapters'][] = [
            'slug' => 'bab-baru',
            'title' => 'Bab Baru',
            'description' => 'Bab tambahan versi 2.',
            'content' => $first['chapters'][0]['content'],
            'questions' => $first['chapters'][0]['questions'],
        ];

        $importer->importSubject($versionTwo);

        $material->refresh();
        $this->assertSame('Judul Editan Admin', $material->title);
        $this->assertSame('Rangkuman editan admin', $material->content['summary']);

        $this->assertSame('Bab Uji Diperbarui', $chapter->refresh()->title);
        $this->assertDatabaseHas('library_chapters', ['source_key' => 'uji-impor/bab-baru', 'title' => 'Bab Baru']);
        $this->assertSame(2, LibraryChapter::count());
        $this->assertSame(2, LibraryMaterial::count());
        $this->assertSame(1, LibraryMaterial::where('title', 'Judul Editan Admin')->count(), 'Materi yang diedit admin tidak boleh bersuplikasi.');
    }
}
