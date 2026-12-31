<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudyScheduleRequest;
use App\Models\StudySchedule;
use App\Support\StudySubjectResolver;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyScheduleController extends Controller
{
    /**
     * Show the form for creating a schedule.
     */
    public function create(Request $request): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        return view('study-planner.schedules.form', [
            'schedule' => null,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
            'selectedDate' => (string) $request->query('date', today()->toDateString()),
        ]);
    }

    /**
     * Store a newly created schedule.
     */
    public function store(StudyScheduleRequest $request): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $data = $request->validated();
        [$start, $end] = $this->timeRange($data);

        $request->user()->studySchedules()->create([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'study_date' => $data['study_date'],
            'start_time' => $start->format('H:i:s'),
            'end_time' => $end->format('H:i:s'),
        ]);

        return $this->backToPlanner($data['study_date'], 'Jadwal belajar berhasil disimpan.');
    }

    /**
     * Show the form for editing a schedule.
     */
    public function edit(Request $request, StudySchedule $schedule): View|RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $schedule);

        return view('study-planner.schedules.form', [
            'schedule' => $schedule,
            'subjects' => $request->user()->studySubjects()->orderBy('name')->pluck('name'),
            'selectedDate' => $schedule->study_date->toDateString(),
        ]);
    }

    /**
     * Update the given schedule.
     */
    public function update(StudyScheduleRequest $request, StudySchedule $schedule): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $schedule);

        $data = $request->validated();
        [$start, $end] = $this->timeRange($data);

        $schedule->update([
            'study_subject_id' => StudySubjectResolver::resolve($request->user(), $data['study_subject'] ?? null),
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'study_date' => $data['study_date'],
            'start_time' => $start->format('H:i:s'),
            'end_time' => $end->format('H:i:s'),
        ]);

        return $this->backToPlanner($data['study_date'], 'Jadwal belajar berhasil diperbarui.');
    }

    /**
     * Delete the given schedule.
     */
    public function destroy(Request $request, StudySchedule $schedule): RedirectResponse
    {
        if ($blocked = $this->demoGuard($request)) {
            return $blocked;
        }

        $this->ensureOwner($request, $schedule);

        $schedule->delete();

        return back()->with('status', 'Jadwal belajar berhasil dihapus.');
    }

    /**
     * Combine the submitted times into a start/end pair, honouring an explicit duration.
     *
     * @param  array<string, mixed>  $data
     * @return array{0: Carbon, 1: Carbon}
     */
    private function timeRange(array $data): array
    {
        $start = Carbon::parse($data['study_date'].' '.$data['start_time']);
        $end = Carbon::parse($data['study_date'].' '.$data['end_time']);

        if (! empty($data['duration_minutes'])) {
            $end = $start->copy()->addMinutes((int) $data['duration_minutes']);
        }

        return [$start, $end];
    }

    private function backToPlanner(string $date, string $message): RedirectResponse
    {
        return redirect()
            ->route('study-planner', [
                'tab' => 'jadwal',
                'month' => Carbon::parse($date)->format('Y-m'),
                'date' => Carbon::parse($date)->toDateString(),
            ])
            ->with('status', $message);
    }

    private function ensureOwner(Request $request, StudySchedule $schedule): void
    {
        abort_unless($schedule->user_id === $request->user()->id, 404);
    }

    /**
     * Super Admin memakai data demo di Study Planner sehingga perubahan data
     * dari akun tersebut tidak diizinkan.
     */
    private function demoGuard(Request $request): ?RedirectResponse
    {
        if ($request->user()?->isSuperAdmin()) {
            return redirect()
                ->route('study-planner', ['tab' => 'jadwal'])
                ->with('status', 'Mode demo Super Admin: data contoh tidak dapat diubah.');
        }

        return null;
    }
}
