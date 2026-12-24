<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuizRequest;
use App\Models\ActivityLog;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizSubject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'subject' => ['nullable', 'integer', Rule::exists('quiz_subjects', 'id')],
            'difficulty' => ['nullable', Rule::in(array_keys(Quiz::DIFFICULTIES))],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif'])],
        ]);

        $search = (string) ($validated['search'] ?? '');
        $term = '%'.addcslashes($search, '%_\\').'%';

        $quizzes = Quiz::query()
            ->with(['subject', 'topic'])
            ->withCount([
                'questions',
                'questions as essay_questions_count' => fn ($query) => $query->where('type', Question::TYPE_ESSAY),
                'questions as multiple_choice_questions_count' => fn ($query) => $query->where('type', Question::TYPE_MULTIPLE_CHOICE),
            ])
            ->when($search !== '', fn ($query) => $query
                ->where(fn ($inner) => $inner
                    ->where('title', 'like', $term)
                    ->orWhere('description', 'like', $term)))
            ->when($validated['subject'] ?? null, fn ($query, $subject) => $query->where('quiz_subject_id', $subject))
            ->when($validated['difficulty'] ?? null, fn ($query, $difficulty) => $query->where('difficulty', $difficulty))
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('is_active', $status === 'aktif'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.quizzes.index', [
            'quizzes' => $quizzes,
            'subjects' => QuizSubject::orderBy('sort_order')->get(),
            'filters' => $validated,
            'stats' => [
                'sets' => Quiz::count(),
                'active' => Quiz::where('is_active', true)->count(),
                'questions' => Question::count(),
                'essay' => Question::where('type', Question::TYPE_ESSAY)->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.quizzes.form', [
            'quiz' => new Quiz(['difficulty' => Quiz::DIFFICULTY_MEDIUM, 'seconds_per_question' => 60, 'is_active' => true]),
            'subjects' => QuizSubject::with('topics')->orderBy('sort_order')->get(),
            'mode' => 'create',
        ]);
    }

    public function store(QuizRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $quiz = Quiz::create($data);

        ActivityLog::record('quiz.created', 'Menambah bank soal "'.$quiz->title.'"', $quiz);

        return redirect()
            ->route('admin.quizzes.show', $quiz)
            ->with('status', 'Bank soal berhasil dibuat. Tambahkan soal di bawah ini.');
    }

    public function show(Quiz $quiz): View
    {
        $quiz->load(['subject', 'topic', 'questions.options']);

        return view('admin.quizzes.show', [
            'quiz' => $quiz,
            'attemptCount' => $quiz->attempts()->count(),
        ]);
    }

    public function edit(Quiz $quiz): View
    {
        return view('admin.quizzes.form', [
            'quiz' => $quiz,
            'subjects' => QuizSubject::with('topics')->orderBy('sort_order')->get(),
            'mode' => 'edit',
        ]);
    }

    public function update(QuizRequest $request, Quiz $quiz): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $quiz->update($data);

        ActivityLog::record('quiz.updated', 'Memperbarui bank soal "'.$quiz->title.'"', $quiz);

        return redirect()
            ->route('admin.quizzes.show', $quiz)
            ->with('status', 'Bank soal berhasil diperbarui.');
    }

    public function destroy(Quiz $quiz): RedirectResponse
    {
        if ($quiz->attempts()->exists()) {
            return back()->withErrors([
                'delete' => 'Bank soal ini sudah dipakai pengguna. Nonaktifkan saja agar riwayat latihan tetap aman.',
            ]);
        }

        $title = $quiz->title;
        ActivityLog::record('quiz.deleted', 'Menghapus bank soal "'.$title.'"', $quiz);
        $quiz->delete();

        return redirect()
            ->route('admin.quizzes.index')
            ->with('status', 'Bank soal "'.$title.'" telah dihapus.');
    }
}
