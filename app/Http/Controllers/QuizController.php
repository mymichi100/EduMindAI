<?php

namespace App\Http\Controllers;

use App\Http\Requests\StartQuizRequest;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\QuizSubject;
use App\Services\QuizGrader;
use App\Services\SuperAdminDemoData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request, SuperAdminDemoData $demo): View
    {
        $user = $request->user();
        $catalog = $this->catalog();
        $demoMode = $demo->isActiveFor($user);

        if ($demoMode) {
            // Super Admin melihat data demo di memori, bukan data database.
            return view('quiz.index', array_merge([
                'catalog' => $catalog,
                'totalQuestions' => (int) $catalog->sum('questions'),
                'demoMode' => true,
            ], $demo->quiz()));
        }

        $completed = $user->quizAttempts()->where('status', QuizAttempt::STATUS_COMPLETED);

        $favorite = DB::table('quiz_attempts')
            ->join('quizzes', 'quizzes.id', '=', 'quiz_attempts.quiz_id')
            ->join('quiz_subjects', 'quiz_subjects.id', '=', 'quizzes.quiz_subject_id')
            ->where('quiz_attempts.user_id', $user->id)
            ->where('quiz_attempts.status', QuizAttempt::STATUS_COMPLETED)
            ->select('quiz_subjects.name', DB::raw('count(*) as total'))
            ->groupBy('quiz_subjects.name')
            ->orderByDesc('total')
            ->first();

        $trend = (clone $completed)
            ->latest('completed_at')
            ->limit(8)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (QuizAttempt $attempt): array => [
                'label' => $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d M') ?? '-',
                'title' => $attempt->completed_at?->locale(app()->getLocale())->translatedFormat('d F Y') ?? '-',
                'value' => $attempt->score,
            ])
            ->all();

        return view('quiz.index', [
            'catalog' => $catalog,
            'totalQuestions' => (int) $catalog->sum('questions'),
            'attemptCount' => (clone $completed)->count(),
            'averageScore' => (int) round((clone $completed)->avg('score') ?? 0),
            'bestScore' => (int) ((clone $completed)->max('score') ?? 0),
            'lastAttempt' => (clone $completed)->latest('completed_at')->first(),
            'favoriteSubject' => $favorite?->name,
            'trend' => $trend,
            'recentAttempts' => (clone $completed)
                ->with(['quiz.subject', 'quiz.topic'])
                ->latest('completed_at')
                ->limit(5)
                ->get(),
            'demoMode' => false,
        ]);
    }

    public function create(): View
    {
        return view('quiz.setup', [
            'catalog' => $this->catalog(),
            'questionCounts' => QuizAttempt::QUESTION_COUNTS,
            'modes' => QuizAttempt::MODES,
        ]);
    }

    public function store(StartQuizRequest $request, QuizGrader $grader): RedirectResponse
    {
        $quiz = Quiz::query()->findOrFail($request->integer('quiz_id'));

        $attempt = $grader->start(
            $request->user(),
            $quiz,
            $request->integer('question_count'),
            $request->string('mode')->toString() === QuizAttempt::MODE_TIMED,
        );

        return redirect()
            ->route('quiz.attempt', $attempt)
            ->with('status', 'Latihan dimulai. Semoga berhasil!');
    }

    public function history(Request $request): View
    {
        $completed = $request->user()
            ->quizAttempts()
            ->where('status', QuizAttempt::STATUS_COMPLETED);

        return view('quiz.history', [
            'attempts' => (clone $completed)
                ->with(['quiz.subject', 'quiz.topic'])
                ->latest('completed_at')
                ->paginate(10),
            'attemptCount' => (clone $completed)->count(),
            'averageScore' => (int) round((clone $completed)->avg('score') ?? 0),
            'bestScore' => (int) ((clone $completed)->max('score') ?? 0),
        ]);
    }

    /**
     * Kategori yang benar-benar punya soal, lengkap dengan topik dan variasinya.
     * Dipakai halaman utama dan halaman pengaturan latihan.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function catalog(): Collection
    {
        $quizzes = Quiz::query()
            ->where('is_active', true)
            ->whereHas('questions', fn ($query) => $query->where('type', Question::TYPE_MULTIPLE_CHOICE))
            ->with('topic')
            ->withCount(['questions as questions_count' => fn ($query) => $query->where('type', Question::TYPE_MULTIPLE_CHOICE)])
            ->get();

        return QuizSubject::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(function (QuizSubject $subject) use ($quizzes): array {
                $subjectQuizzes = $quizzes->where('quiz_subject_id', $subject->id);

                return [
                    'id' => $subject->id,
                    'name' => $subject->name,
                    'icon' => $subject->icon,
                    'color' => $subject->color,
                    'description' => $subject->description,
                    'questions' => (int) $subjectQuizzes->sum('questions_count'),
                    'topics' => $subjectQuizzes
                        ->groupBy('quiz_topic_id')
                        ->map(fn (Collection $group): array => [
                            'id' => $group->first()->quiz_topic_id,
                            'name' => $group->first()->topic?->name ?? 'Materi',
                            'quizzes' => $group
                                ->sortBy('difficulty')
                                ->map(fn (Quiz $quiz): array => [
                                    'id' => $quiz->id,
                                    'difficulty' => $quiz->difficulty,
                                    'label' => $quiz->difficultyLabel(),
                                    'questions' => (int) $quiz->questions_count,
                                ])
                                ->values()
                                ->all(),
                        ])
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn (array $subject): bool => $subject['questions'] > 0)
            ->values();
    }
}
