<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LibraryQuestionRequest;
use App\Models\ActivityLog;
use App\Models\LibraryChapter;
use App\Models\LibraryQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LibraryQuestionController extends Controller
{
    public function create(LibraryChapter $chapter): View
    {
        return view('admin.library.questions.form', [
            'chapter' => $chapter,
            'question' => new LibraryQuestion([
                'type' => LibraryQuestion::TYPE_MULTIPLE_CHOICE,
                'options' => ['', '', '', ''],
                'correct_answer' => '0',
            ]),
            'mode' => 'create',
        ]);
    }

    public function store(LibraryQuestionRequest $request, LibraryChapter $chapter): RedirectResponse
    {
        $data = $this->payload($request->validated());

        $question = $chapter->questions()->create($data + [
            'sort_order' => (int) $chapter->questions()->max('sort_order') + 1,
        ]);

        $chapter->update(['is_customized' => true]);

        ActivityLog::record('library.question.created', 'Menambah soal perpustakaan pada bab "'.$chapter->title.'"', $question);

        return redirect()
            ->route('admin.library.chapters.show', $chapter)
            ->with('status', 'Soal berhasil ditambahkan ke latihan bab.');
    }

    public function edit(LibraryQuestion $question): View
    {
        $question->loadMissing('chapter.subject');

        return view('admin.library.questions.form', [
            'chapter' => $question->chapter,
            'question' => $question,
            'mode' => 'edit',
        ]);
    }

    public function update(LibraryQuestionRequest $request, LibraryQuestion $question): RedirectResponse
    {
        $question->update($this->payload($request->validated()));
        $question->chapter->update(['is_customized' => true]);

        ActivityLog::record('library.question.updated', 'Memperbarui soal perpustakaan pada bab "'.$question->chapter->title.'"', $question);

        return redirect()
            ->route('admin.library.chapters.show', $question->chapter)
            ->with('status', 'Soal berhasil diperbarui.');
    }

    public function destroy(LibraryQuestion $question): RedirectResponse
    {
        $chapter = $question->chapter;

        ActivityLog::record('library.question.deleted', 'Menghapus soal perpustakaan pada bab "'.$chapter->title.'"', $question);
        $question->delete();
        $chapter->update(['is_customized' => true]);

        return back()->with('status', 'Soal berhasil dihapus dari latihan bab.');
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function payload(array $data): array
    {
        $type = (string) $data['type'];
        $correct = $type === LibraryQuestion::TYPE_MULTIPLE_CHOICE
            ? (string) (int) $data['correct_answer']
            : trim((string) $data['correct_answer']);

        if ($type === LibraryQuestion::TYPE_TRUE_FALSE) {
            $correct = mb_strtolower($correct);
        }

        return [
            'type' => $type,
            'question' => trim((string) $data['question']),
            'options' => $type === LibraryQuestion::TYPE_MULTIPLE_CHOICE
                ? array_values(array_map(fn ($option): string => trim((string) $option), (array) $data['options']))
                : null,
            'correct_answer' => $correct,
            'explanation' => filled($data['explanation'] ?? null) ? trim((string) $data['explanation']) : null,
        ];
    }
}
