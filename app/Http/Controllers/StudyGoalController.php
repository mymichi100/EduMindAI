<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyGoalRequest;
use App\Models\StudyGoal;
use App\Services\StudyGoalProgress;
use App\Support\StudySubjectResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyGoalController extends Controller
{
    /**
     * Show the form for creating a goal.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        return view('study-planner.goals.form', [
            'goal' => null,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
        ]);
    }

    /**
     * Store a newly created goal.
     */
    public function store(StudyGoalRequest $request, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $data = $request->validated();

        $goal = $request->user()->studyGoals()->create([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'period' => $data['period'],
            'target_value' => $data['target_value'],
            'current_value' => 0,
            'unit' => $data['type'] === StudyGoal::TYPE_TASK ? 'tugas' : 'menit',
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
        ]);

        $progress->sync($request->user());

        return redirect()
            ->route('study-planner', ['tab' => 'target'])
            ->with('status', 'Target belajar berhasil disimpan. Progres dihitung otomatis dari aktivitasmu.');
    }

    /**
     * Show the form for editing a goal.
     */
    public function edit(Request $request, StudyGoal $goal): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $goal);

        return view('study-planner.goals.form', [
            'goal' => $goal,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
        ]);
    }

    /**
     * Update the given goal.
     */
    public function update(StudyGoalRequest $request, StudyGoal $goal, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $goal);

        $data = $request->validated();

        $goal->update([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'period' => $data['period'],
            'target_value' => $data['target_value'],
            'unit' => $data['type'] === StudyGoal::TYPE_TASK ? 'tugas' : 'menit',
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
        ]);

        $progress->sync($request->user());

        return redirect()
            ->route('study-planner', ['tab' => 'target'])
            ->with('status', 'Target belajar berhasil diperbarui.');
    }

    /**
     * Delete the given goal.
     */
    public function destroy(Request $request, StudyGoal $goal): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $goal);

        $goal->delete();

        return back()->with('status', 'Target belajar berhasil dihapus.');
    }

    private function ensureOwner(Request $request, StudyGoal $goal): void
    {
        abort_unless($goal->user_id === $request->user()->id, 404);
    }

    /**
     * Super Admin memakai data demo di Study Planner sehingga perubahan data
     * dari akun tersebut tidak diizinkan.
     */
    private function demoGuard(Request $request): ?RedirectResponse
    {
        if ($request->user()?->isSuperAdmin()) {
            return redirect()
                ->route('study-planner', ['tab' => 'target'])
                ->with('status', 'Mode demo Super Admin: data contoh tidak dapat diubah.');
        }

        return null;
    }
}
