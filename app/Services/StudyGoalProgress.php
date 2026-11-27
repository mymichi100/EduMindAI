<?php

namespace App\Services;

use App\Models\StudyGoal;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

/**
 * Keeps StudyGoal::current_value derived from real study activity.
 */
class StudyGoalProgress
{
    /**
     * Recalculate the progress of every goal owned by the user.
     */
    public function sync(User $user): void
    {
        foreach ($user->studyGoals()->get() as $goal) {
            $value = $this->measure($user, $goal);

            if ((int) $goal->current_value !== $value) {
                $goal->forceFill(['current_value' => $value])->save();
            }
        }
    }

    /**
     * Current achievement of a single goal, based on its type and period.
     */
    public function measure(User $user, StudyGoal $goal): int
    {
        $start = $goal->start_date->copy()->startOfDay();
        $end = $goal->end_date->copy()->endOfDay();

        if ($goal->type === StudyGoal::TYPE_TASK) {
            return (int) $user->studyTasks()
                ->where('status', StudyTask::STATUS_DONE)
                ->whereNotNull('completed_at')
                ->whereBetween('completed_at', [$start, $end])
                ->when(
                    $goal->study_subject_id,
                    fn (Builder $query) => $query->where('study_subject_id', $goal->study_subject_id),
                )
                ->count();
        }

        return (int) $user->studySessions()
            ->where('type', StudySession::TYPE_FOCUS)
            ->whereBetween('started_at', [$start, $end])
            ->when(
                $goal->study_subject_id,
                fn (Builder $query) => $query->where('study_subject_id', $goal->study_subject_id),
            )
            ->sum('duration_minutes');
    }
}
