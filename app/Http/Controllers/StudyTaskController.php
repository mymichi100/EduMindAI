<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyTaskRequest;
use App\Models\StudyTask;
use App\Services\StudyGoalProgress;
use App\Support\StudySubjectResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudyTaskController extends Controller
{
    /**
     * Show the form for creating a task.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        return view('study-planner.tasks.form', [
            'task' => null,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
        ]);
    }

    /**
     * Store a newly created task.
     */
    public function store(StudyTaskRequest $request, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $data = $request->validated();

        $request->user()->studyTasks()->create([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'assigned_date' => $data['assigned_date'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'],
            'priority' => $data['priority'],
            'completed_at' => $data['status'] === StudyTask::STATUS_DONE ? now() : null,
        ]);

        $progress->sync($request->user());

        return redirect()
            ->route('study-planner', ['tab' => 'tugas'])
            ->with('status', 'Tugas berhasil ditambahkan.');
    }

    /**
     * Show the form for editing a task.
     */
    public function edit(Request $request, StudyTask $task): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $task);

        return view('study-planner.tasks.form', [
            'task' => $task,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
        ]);
    }

    /**
     * Update the given task.
     */
    public function update(StudyTaskRequest $request, StudyTask $task, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $task);

        $data = $request->validated();
        $isDone = $data['status'] === StudyTask::STATUS_DONE;

        $task->update([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'assigned_date' => $data['assigned_date'] ?? null,
            'due_date' => $data['due_date'] ?? null,
            'status' => $data['status'],
            'priority' => $data['priority'],
            'completed_at' => $isDone ? ($task->completed_at ?? now()) : null,
        ]);

        $progress->sync($request->user());

        return redirect()
            ->route('study-planner', ['tab' => 'tugas'])
            ->with('status', 'Tugas berhasil diperbarui.');
    }

    /**
     * Change only the status of a task (used by "Tandai Selesai").
     */
    public function updateStatus(Request $request, StudyTask $task, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $task);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(StudyTask::STATUSES))],
        ]);

        $isDone = $data['status'] === StudyTask::STATUS_DONE;

        $task->update([
            'status' => $data['status'],
            'completed_at' => $isDone ? ($task->completed_at ?? now()) : null,
        ]);

        $progress->sync($request->user());

        return back()->with('status', match ($data['status']) {
            StudyTask::STATUS_DONE => 'Tugas ditandai selesai.',
            StudyTask::STATUS_IN_PROGRESS => 'Tugas ditandai sedang dikerjakan.',
            default => 'Tugas dikembalikan ke daftar belum dikerjakan.',
        });
    }

    /**
     * Delete the given task.
     */
    public function destroy(Request $request, StudyTask $task, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $task);

        $task->delete();

        $progress->sync($request->user());

        return back()->with('status', 'Tugas berhasil dihapus.');
    }

    private function ensureOwner(Request $request, StudyTask $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 404);
    }

    /**
     * Super Admin memakai data demo di Study Planner sehingga perubahan data
     * dari akun tersebut tidak diizinkan.
     */
    private function demoGuard(Request $request): ?RedirectResponse
    {
        if ($request->user()?->isSuperAdmin()) {
            return redirect()
                ->route('study-planner', ['tab' => 'tugas'])
                ->with('status', 'Mode demo Super Admin: data contoh tidak dapat diubah.');
        }

        return null;
    }
}
