<?php

namespace Tests\Feature;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Database\Seeders\QuizSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuizPracticeTest extends TestCase
{
    use RefreshDatabase;

    private function quizWithFiveQuestions(): Quiz
    {
        $this->seed(QuizSeeder::class);

        return Quiz::query()->has('questions', '>=', 5)->firstOrFail();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('quiz.index'))->assertRedirect('/login');
        $this->get(route('quiz.create'))->assertRedirect('/login');
    }

    public function test_overview_page_shows_categories_and_statistics(): void
    {
        $this->seed(QuizSeeder::class);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('quiz.index'))
            ->assertOk()
            ->assertSee('Latihan Soal')
            ->assertSee('Kategori Mata Pelajaran')
            ->assertSee('Matematika')
            ->assertSee('soal tersedia');
    }

    public function test_setup_page_only_lists_quizzes_with_questions(): void
    {
        $this->seed(QuizSeeder::class);
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('quiz.create'))->assertOk();

        // Katalog dikirim ke Alpine sebagai JSON dan hanya berisi kuis yang punya soal.
        $response->assertSee('Aljabar');
        $this->assertSame(0, Quiz::query()->doesntHave('questions')->count());
        $this->assertSame(0, Quiz::query()->has('questions')->where('is_active', false)->count());
    }

    public function test_user_can_start_a_quiz_and_answers_are_prepared(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_TIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();

        $response->assertRedirect(route('quiz.attempt', $attempt));
        $this->assertSame(QuizAttempt::STATUS_IN_PROGRESS, $attempt->status);
        $this->assertSame(5, $attempt->question_count);
        $this->assertSame(5 * $quiz->seconds_per_question, $attempt->time_limit_seconds);
        $this->assertCount(5, $attempt->answers);
    }

    public function test_question_count_larger_than_available_is_rejected(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 20,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ])->assertSessionHasErrors('question_count');

        $this->assertSame(0, QuizAttempt::query()->count());
    }

    public function test_working_page_hides_correct_answers_and_explanations(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();
        $question = $attempt->answers()->with('question')->first()->question;

        $this->actingAs($user)
            ->get(route('quiz.attempt', $attempt))
            ->assertOk()
            ->assertDontSee($question->explanation, false)
            ->assertDontSee('Jawaban benar');
    }

    public function test_submission_is_graded_on_the_backend_and_saved(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();
        $attempt->load('answers.question.options');

        // Jawab benar 3 soal, salah 1 soal, biarkan 1 kosong.
        $answers = [];
        foreach ($attempt->answers->values() as $index => $answer) {
            if ($index === 3) {
                $answers[$answer->question_id] = $answer->question->options->firstWhere('is_correct', false)->id;
            } elseif ($index < 3) {
                $answers[$answer->question_id] = $answer->question->options->firstWhere('is_correct', true)->id;
            }
        }

        $this->actingAs($user)
            ->post(route('quiz.attempt.submit', $attempt), [
                'answers' => $answers,
                'marked' => [$attempt->answers->first()->question_id],
            ])
            ->assertRedirect(route('quiz.attempt.result', $attempt));

        $attempt->refresh();

        $this->assertSame(QuizAttempt::STATUS_COMPLETED, $attempt->status);
        $this->assertSame(3, $attempt->correct_count);
        $this->assertSame(1, $attempt->wrong_count);
        $this->assertSame(1, $attempt->unanswered_count);
        $this->assertSame(60, $attempt->score);
        $this->assertNotNull($attempt->completed_at);
        $this->assertNotNull($attempt->duration_seconds);
        $this->assertTrue($attempt->answers()->where('marked_for_review', true)->exists());
    }

    public function test_second_submission_does_not_change_the_score(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();
        $attempt->load('answers.question.options');

        $correct = [];
        foreach ($attempt->answers as $answer) {
            $correct[$answer->question_id] = $answer->question->options->firstWhere('is_correct', true)->id;
        }

        $this->actingAs($user)->post(route('quiz.attempt.submit', $attempt), ['answers' => $correct]);
        $this->actingAs($user)->post(route('quiz.attempt.submit', $attempt), ['answers' => []]);

        $attempt->refresh();

        $this->assertSame(100, $attempt->score);
        $this->assertSame(5, $attempt->correct_count);
    }

    public function test_result_and_review_pages_show_explanations(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();
        $this->actingAs($user)->post(route('quiz.attempt.submit', $attempt), ['answers' => []]);
        $attempt->refresh();

        $this->actingAs($user)
            ->get(route('quiz.attempt.result', $attempt))
            ->assertOk()
            ->assertSee('Nilai Akhir')
            ->assertSee('Tidak dijawab');

        $question = $attempt->answers()->with('question')->first()->question;

        $this->actingAs($user)
            ->get(route('quiz.attempt.review', $attempt))
            ->assertOk()
            ->assertSee('Pembahasan')
            ->assertSee($question->explanation, false);

        // Riwayat memuat latihan milik user.
        $this->actingAs($user)
            ->get(route('quiz.history'))
            ->assertOk()
            ->assertSee('Riwayat Latihan')
            ->assertSee($quiz->subject->name);
    }

    public function test_user_cannot_view_another_users_attempt(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($owner)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_UNTIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();

        $this->actingAs($other)->get(route('quiz.attempt', $attempt))->assertNotFound();
        $this->actingAs($other)->post(route('quiz.attempt.submit', $attempt), [])->assertNotFound();
    }

    public function test_expired_attempt_is_graded_automatically_using_server_time(): void
    {
        $quiz = $this->quizWithFiveQuestions();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('quiz.store'), [
            'quiz_id' => $quiz->id,
            'question_count' => 5,
            'mode' => QuizAttempt::MODE_TIMED,
        ]);

        $attempt = QuizAttempt::query()->firstOrFail();
        $attempt->forceFill(['started_at' => now()->subMinutes(30)])->save();

        $this->actingAs($user)
            ->get(route('quiz.attempt', $attempt))
            ->assertRedirect(route('quiz.attempt.result', $attempt));

        $attempt->refresh();

        $this->assertSame(QuizAttempt::STATUS_COMPLETED, $attempt->status);
        $this->assertSame(0, $attempt->score);
        $this->assertSame(5, $attempt->unanswered_count);
        $this->assertSame((int) $attempt->time_limit_seconds, $attempt->duration_seconds);
    }
}
