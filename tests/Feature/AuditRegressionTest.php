<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizSubject;
use App\Models\QuizTopic;
use App\Models\StudyMaterial;
use App\Models\User;
use Database\Seeders\QuizSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    private function subjectWithTopic(string $name = 'Matematika', string $slug = 'matematika'): array
    {
        $subject = QuizSubject::create([
            'name' => $name,
            'slug' => $slug,
            'icon' => 'calculator',
            'color' => 'brand',
            'is_active' => true,
        ]);

        $topic = QuizTopic::create([
            'quiz_subject_id' => $subject->id,
            'name' => 'Aljabar',
        ]);

        return [$subject, $topic];
    }

    private function quiz(string $title = 'Latihan Aljabar'): Quiz
    {
        [$subject, $topic] = $this->subjectWithTopic();

        return Quiz::create([
            'quiz_subject_id' => $subject->id,
            'quiz_topic_id' => $topic->id,
            'title' => $title,
            'difficulty' => Quiz::DIFFICULTY_EASY,
            'seconds_per_question' => 60,
            'is_active' => true,
        ]);
    }

    private function addMultipleChoiceQuestion(Quiz $quiz, string $body, int $position = 0): Question
    {
        $question = $quiz->questions()->create([
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'body' => $body,
            'explanation' => 'Pembahasan '.$body,
            'position' => $position,
        ]);

        foreach (['A', 'B', 'C', 'D'] as $index => $option) {
            $question->options()->create([
                'label' => $option,
                'body' => $body.' pilihan '.$option,
                'is_correct' => $index === 0,
                'position' => $index,
            ]);
        }

        return $question;
    }

    private function addEssayQuestion(Quiz $quiz, string $body, int $position = 0): Question
    {
        return $quiz->questions()->create([
            'type' => Question::TYPE_ESSAY,
            'body' => $body,
            'explanation' => 'Pembahasan esai.',
            'position' => $position,
        ]);
    }

    private function quizWithFiveQuestions(): Quiz
    {
        $this->seed(QuizSeeder::class);

        return Quiz::query()->has('questions', '>=', 5)->where('is_active', true)->firstOrFail();
    }

    private function materialFor(User $user): StudyMaterial
    {
        return $user->studyMaterials()->create([
            'title' => 'Materi AI Audit',
            'topic' => 'Topik',
            'description' => 'Deskripsi',
            'grade_level' => 'sma',
            'class_level' => 'Kelas 10',
            'depth' => 'standar',
            'content' => [
                'objectives' => ['Tujuan'],
                'sections' => [['heading' => null, 'body' => 'Isi materi audit.']],
                'examples' => [],
                'applications' => [],
                'key_points' => [],
                'conclusion' => 'Kesimpulan.',
            ],
            'status' => 'siap',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function geminiQuizResponse(int $count): array
    {
        $questions = [];

        for ($index = 1; $index <= $count; $index++) {
            $questions[] = [
                'question' => 'Soal nomor '.$index.'?',
                'options' => ['Pilihan A', 'Pilihan B', 'Pilihan C', 'Pilihan D'],
                'answer_index' => 0,
                'explanation' => 'Jawaban A benar.',
            ];
        }

        return [
            'candidates' => [[
                'content' => ['parts' => [['text' => json_encode(['questions' => $questions])]]],
            ]],
        ];
    }

    private function fakeQuizResponses(int $firstCount, int $secondCount): void
    {
        config()->set('services.gemini.key', 'test-key');

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::sequence()
                ->push($this->geminiQuizResponse($firstCount))
                ->push($this->geminiQuizResponse($secondCount)),
        ]);
    }

    public function test_essay_only_quiz_is_not_listed_and_cannot_be_started(): void
    {
        $quiz = $this->quiz();

        for ($index = 0; $index < 5; $index++) {
            $this->addEssayQuestion($quiz, 'Soal esai '.$index, $index);
        }

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('quiz.create'))
            ->assertOk()
            ->assertSee('Belum ada soal tersedia');

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ])->assertSessionHasErrors('question_count');

        $this->assertSame(0, QuizAttempt::query()->count());
    }

    public function test_mixed_quiz_counts_only_multiple_choice_questions_as_available(): void
    {
        $quiz = $this->quiz();
        $this->addMultipleChoiceQuestion($quiz, 'Soal pilihan ganda 1', 0);
        $this->addMultipleChoiceQuestion($quiz, 'Soal pilihan ganda 2', 1);

        for ($index = 0; $index < 3; $index++) {
            $this->addEssayQuestion($quiz, 'Soal esai '.$index, 2 + $index);
        }

        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('quiz.create'))->assertOk();
        $catalog = $response->viewData('catalog');

        $this->assertSame(2, $catalog->first()['questions']);
        $this->assertSame(2, $catalog->first()['topics'][0]['quizzes'][0]['questions']);

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ])->assertSessionHasErrors('question_count');

        $this->assertSame(0, QuizAttempt::query()->count());
    }

    public function test_expired_timed_attempt_rejects_late_answers_and_is_graded_empty(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_TIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();
        $attempt->load('answers.question.options');

        $answers = [];
        foreach ($attempt->answers as $answer) {
            $answers[$answer->question_id] = $answer->question->options->firstWhere('is_correct', true)->id;
        }

        $attempt->forceFill(['started_at' => now()->subMinutes(30)])->save();

        $this->actingAs($user)
            ->post(route('quiz.attempt.submit', $attempt), ['answers' => $answers])
            ->assertRedirect(route('quiz.attempt.result', $attempt));

        $attempt->refresh();

        $this->assertSame(QuizAttempt::STATUS_COMPLETED, $attempt->status);
        $this->assertSame(0, $attempt->correct_count);
        $this->assertSame(5, $attempt->unanswered_count);
        $this->assertSame(0, $attempt->score);
        $this->assertSame(0, $attempt->answers()->whereNotNull('question_option_id')->count());
    }

    public function test_admin_cannot_edit_question_that_has_been_answered(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
        $quiz = $this->quiz();
        $question = $this->addMultipleChoiceQuestion($quiz, 'Soal awal');
        $optionIds = $question->options()->pluck('id')->all();

        $user = User::factory()->create();
        $attempt = $user->quizAttempts()->create([
            'quiz_id' => $quiz->id,
            'status' => QuizAttempt::STATUS_COMPLETED,
            'question_count' => 1,
            'score' => 100,
            'started_at' => now(),
            'completed_at' => now(),
        ]);
        $answer = $attempt->answers()->create([
            'question_id' => $question->id,
            'question_option_id' => $optionIds[0],
            'position' => 0,
            'is_correct' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.questions.update', [$quiz, $question]), [
            'type' => Question::TYPE_MULTIPLE_CHOICE,
            'body' => 'Soal diubah',
            'explanation' => 'Pembahasan baru',
            'options' => ['A baru', 'B baru', 'C baru', 'D baru'],
            'correct_answer' => 0,
        ])->assertSessionHasErrors('question');

        $this->assertSame('Soal awal', $question->fresh()->body);
        $this->assertSame($optionIds, $question->fresh()->options()->pluck('id')->all());
        $this->assertSame($optionIds[0], $answer->fresh()->question_option_id);
    }

    public function test_regenerating_material_ai_quiz_keeps_answered_questions(): void
    {
        $user = User::factory()->create();
        $material = $this->materialFor($user);
        $this->fakeQuizResponses(2, 5);

        $this->actingAs($user)
            ->post(route('materials.quiz', ['ai', $material->id]))
            ->assertRedirect();

        $first = QuizAttempt::query()->firstOrFail();
        $this->assertSame(2, $first->question_count);

        $first->load('answers.question.options');
        $answers = [];
        foreach ($first->answers as $answer) {
            $answers[$answer->question_id] = $answer->question->options->firstWhere('is_correct', true)->id;
        }

        $this->actingAs($user)
            ->post(route('quiz.attempt.submit', $first), ['answers' => $answers])
            ->assertRedirect();

        $first->refresh();
        $this->assertSame(100, $first->score);

        $originalQuestionIds = $first->answers()->pluck('question_id')->sort()->values()->all();
        $this->assertCount(2, $originalQuestionIds);

        $this->actingAs($user)
            ->post(route('materials.quiz', ['ai', $material->id]))
            ->assertRedirect();

        $this->assertSame(
            $originalQuestionIds,
            Question::query()->whereIn('id', $originalQuestionIds)->orderBy('id')->pluck('id')->all(),
        );
        $this->assertSame(5, Quiz::query()->firstOrFail()->questions()->count());
        $this->assertSame(0, $first->answers()->whereNull('question_option_id')->count());

        $second = QuizAttempt::query()->whereKeyNot($first->id)->firstOrFail();
        $this->assertSame(5, $second->question_count);

        $this->actingAs($user)
            ->post(route('quiz.attempt.submit', $second), ['answers' => []])
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('quiz.attempt.result', $second))
            ->assertOk()
            ->assertSee('Ulangi Latihan');
    }

    public function test_user_who_attempted_inactive_material_quiz_can_repeat_it_and_others_cannot(): void
    {
        $user = User::factory()->create();
        $material = $this->materialFor($user);
        $this->fakeQuizResponses(5, 5);

        $this->actingAs($user)
            ->post(route('materials.quiz', ['ai', $material->id]))
            ->assertRedirect();

        $quiz = Quiz::query()->firstOrFail();
        $this->assertFalse($quiz->is_active);

        $first = QuizAttempt::query()->firstOrFail();
        $this->actingAs($user)
            ->post(route('quiz.attempt.submit', $first), ['answers' => []])
            ->assertRedirect();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(2, $user->quizAttempts()->count());

        $other = User::factory()->create();
        $this->actingAs($other)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ])->assertSessionHasErrors('quiz_id');
    }

    public function test_result_page_hides_repeat_button_when_question_count_is_not_allowed(): void
    {
        $user = User::factory()->create();
        $material = $this->materialFor($user);
        $this->fakeQuizResponses(2, 2);

        $this->actingAs($user)
            ->post(route('materials.quiz', ['ai', $material->id]))
            ->assertRedirect();

        $attempt = QuizAttempt::query()->firstOrFail();
        $this->assertSame(2, $attempt->question_count);

        $this->actingAs($user)
            ->post(route('quiz.attempt.submit', $attempt), ['answers' => []])
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('quiz.attempt.result', $attempt))
            ->assertOk()
            ->assertDontSee('Ulangi Latihan');
    }

    public function test_forgot_password_endpoint_is_rate_limited(): void
    {
        Notification::fake();

        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post('/forgot-password', ['email' => 'user@example.com'])
                ->assertSessionHasNoErrors();
        }

        $this->post('/forgot-password', ['email' => 'user@example.com'])->assertStatus(429);
    }

    public function test_register_endpoint_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $this->post('/register', [
                'name' => 'Buffy Summers',
                'email' => 'bukan-email',
                'password' => 'Sunnyvale123',
                'password_confirmation' => 'Sunnyvale123',
                'terms' => '1',
            ])->assertSessionHasErrors('email');
        }

        $this->post('/register', [
            'name' => 'Buffy Summers',
            'email' => 'bukan-email',
            'password' => 'Sunnyvale123',
            'password_confirmation' => 'Sunnyvale123',
            'terms' => '1',
        ])->assertStatus(429);
    }

    public function test_study_planner_ignores_invalid_calendar_date_query(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('study-planner', ['month' => '2026-01', 'date' => '2026-02-31']))
            ->assertOk();

        $selected = $response->viewData('selectedDate');

        $this->assertSame('2026-01-01', $selected->format('Y-m-d'));
    }
}
