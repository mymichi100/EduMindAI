<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudySessionRequest;
use App\Models\StudySession;
use App\Services\StudyGoalProgress;
use App\Support\StudySubjectResolver;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudySessionController extends Controller
{
    /**
     * Show the form for logging a study activity.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        return view('study-planner.sessions.form', [
            'session' => null,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
        ]);
    }

    /**
     * Store a completed study activity.
     */
    public function store(StudySessionRequest $request, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $data = $request->validated();

        $start = Carbon::parse($data['study_date'].' '.$data['start_time']);
        $end = Carbon::parse($data['study_date'].' '.$data['end_time']);

        if (! empty($data['duration_minutes'])) {
            $end = $start->copy()->addMinutes((int) $data['duration_minutes']);
        }

        $request->user()->studySessions()->create([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'type' => StudySession::TYPE_FOCUS,
            'duration_minutes' => max(1, (int) $start->diffInMinutes($end)),
            'started_at' => $start,
            'ended_at' => $end,
            'notes' => $data['notes'] ?? null,
        ]);

        $progress->sync($request->user());

        return redirect()
            ->route('study-planner', ['tab' => 'aktivitas'])
            ->with('status', 'Aktivitas belajar berhasil dicatat dan masuk ke riwayat.');
    }

    /**
     * Delete a logged activity.
     */
    public function destroy(Request $request, StudySession $session, StudyGoalProgress $progress): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        abort_unless($session->user_id === $request->user()->id, 404);

        $session->delete();

        $progress->sync($request->user());

        return back()->with('status', 'Aktivitas belajar berhasil dihapus.');
    }

    /**
     * Super Admin memakai data demo di Study Planner sehingga perubahan data
     * dari akun tersebut tidak diizinkan.
     */
    private function demoGuard(Request $request): ?RedirectResponse
    {
        if ($request->user()?->isSuperAdmin()) {
            return redirect()
                ->route('study-planner', ['tab' => 'aktivitas'])
                ->with('status', 'Mode demo Super Admin: data contoh tidak dapat diubah.');
        }

        return null;
    }
}
