<?php

namespace Database\Seeders;

use App\Models\StudyGoal;
use App\Models\StudySession;
use App\Models\StudyTask;
use App\Models\User;
use App\Services\StudyGoalProgress;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Mengisi satu akun demo dengan data belajar yang wajar agar tampilan
 * EduMindAI (dashboard, study planner, analitik, dan pengaturan) bisa dilihat
 * dalam kondisi "terisi".
 *
 * Jalankan: php artisan db:seed --class=DemoDataSeeder
 *
 * Seeder ini hanya menyentuh akun demo (DEMO_EMAIL). Menjalankannya ulang akan
 * membersihkan data belajar akun itu lalu membuatnya kembali.
 *
 * Untuk mengisi akun lain (mis. akun yang sedang login):
 *
 *   php artisan tinker --execute="app(Database\Seeders\DemoDataSeeder::class)
 *       ->seedFor(App\Models\User::where('email', 'email@kamu.test')->first());"
 */
class DemoDataSeeder extends Seeder
{
    public const DEMO_NAME = 'Raka Pratama';

    public const DEMO_EMAIL = 'demo@edumindai.test';

    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Data demo tidak boleh dibuat di lingkungan production.');
        }

        $user = User::where('email', self::DEMO_EMAIL)->first();
        $generatedPassword = null;

        if ($user === null) {
            $generatedPassword = Str::password(24);

            $user = User::query()->create([
                'name' => self::DEMO_NAME,
                'email' => self::DEMO_EMAIL,
                'password' => Hash::make($generatedPassword),
                'email_verified_at' => now(),
            ]);
        }

        $this->seedFor($user);

        $this->command?->info('Data demo dibuat untuk: '.self::DEMO_EMAIL);

        if ($generatedPassword !== null) {
            $this->command?->warn('Password akun demo bersifat acak dan hanya ditampilkan sekali: '.$generatedPassword);
            $this->command?->warn('Simpan password ini bila perlu login ke akun demo.');
        } else {
            $this->command?->info('Password akun demo yang sudah ada tidak diubah.');
        }
    }

    /**
     * Isi satu akun dengan data belajar contoh.
     *
     * Dipakai oleh run() untuk akun demo, dan bisa dipanggil langsung untuk
     * akun lain, mis. lewat: app(DemoDataSeeder::class)->seedFor($user).
     */
    public function seedFor(User $user): void
    {
        // Bersihkan hanya data belajar milik akun ini agar seeder aman dijalankan ulang
        // (akun dan password user tidak diubah).
        $user->studyProgressEntries()->delete();
        $user->studySessions()->delete();
        $user->studyGoals()->delete();
        $user->studyTasks()->delete();
        $user->studySchedules()->delete();
        $user->studySubjects()->delete();

        $subjects = collect([
            ['name' => 'Matematika', 'color' => 'brand'],
            ['name' => 'Fisika', 'color' => 'sky'],
            ['name' => 'Biologi', 'color' => 'emerald'],
            ['name' => 'Bahasa Inggris', 'color' => 'amber'],
        ])->mapWithKeys(fn (array $subject): array => [
            $subject['name'] => $user->studySubjects()->create($subject),
        ]);

        $today = today();
        $pick = fn (array $items, int $seed): mixed => $items[$seed % count($items)];

        /* ---------------------------------------------------------------
         | Sesi fokus 40 hari terakhir (mengisi grafik harian/mingguan/bulanan)
         * --------------------------------------------------------------- */
        for ($daysAgo = 39; $daysAgo >= 0; $daysAgo--) {
            $date = $today->copy()->subDays($daysAgo);
            $sessionCount = $daysAgo % 7 === 0 ? 1 : (($daysAgo % 3 === 0) ? 2 : 1);

            for ($index = 0; $index < $sessionCount; $index++) {
                $subject = $pick($subjects->values()->all(), $daysAgo + $index);
                $start = $date->copy()->setTime(19 + $index, 15);
                $minutes = 25 + (($daysAgo * 7 + $index * 13) % 46);

                $user->studySessions()->create([
                    'study_subject_id' => $subject->id,
                    'type' => StudySession::TYPE_FOCUS,
                    'duration_minutes' => $minutes,
                    'started_at' => $start,
                    'ended_at' => $start->copy()->addMinutes($minutes),
                    'notes' => $minutes >= 50
                        ? 'Sesi fokus '.$subject->name.' — latihan soal dan ringkasan materi.'
                        : null,
                ]);

                $user->studySessions()->create([
                    'study_subject_id' => null,
                    'type' => StudySession::TYPE_BREAK,
                    'duration_minutes' => 5,
                    'started_at' => $start->copy()->addMinutes($minutes + 1),
                    'ended_at' => $start->copy()->addMinutes($minutes + 6),
                    'notes' => null,
                ]);
            }
        }

        /* ---------------------------------------------------------------
         | Progres harian per mata pelajaran (bahan analitik)
         * --------------------------------------------------------------- */
        for ($daysAgo = 27; $daysAgo >= 0; $daysAgo -= 2) {
            $date = $today->copy()->subDays($daysAgo);
            $subject = $pick($subjects->values()->all(), $daysAgo);

            // Lewat relasi agar user_id terisi walau seeder dipanggil di luar db:seed.
            $user->studyProgressEntries()->create([
                'study_subject_id' => $subject->id,
                'recorded_on' => $date,
                'minutes_studied' => 30 + ($daysAgo * 5) % 70,
                'tasks_completed' => $daysAgo % 3 === 0 ? 2 : 1,
                'sessions_completed' => 1 + ($daysAgo % 2),
            ]);
        }

        /* ---------------------------------------------------------------
         | Jadwal belajar: hari ini, beberapa hari ke depan, dan pekan lalu
         * --------------------------------------------------------------- */
        $schedulePlan = [
            [0, 'Matematika', 'Latihan soal limit fungsi', 16, 0, 17, 30],
            [0, 'Bahasa Inggris', 'Reading comprehension: short stories', 19, 30, 20, 15],
            [1, 'Fisika', 'Praktikum laporan gerak parabola', 15, 30, 17, 0],
            [2, 'Biologi', 'Review sistem ekskresi', 18, 0, 19, 0],
            [3, 'Matematika', 'Persiapan ulangan harian', 16, 30, 18, 0],
            [5, 'Bahasa Inggris', 'Latihan listening section', 20, 0, 20, 45],
            [-2, 'Fisika', 'Belajar hukum Newton', 19, 0, 20, 0],
            [-6, 'Biologi', 'Membuat rangkuman genetika', 16, 0, 17, 15],
        ];

        foreach ($schedulePlan as [$offset, $subjectName, $title, $startHour, $startMinute, $endHour, $endMinute]) {
            $date = $today->copy()->addDays($offset);

            $user->studySchedules()->create([
                'study_subject_id' => $subjects[$subjectName]->id,
                'title' => $title,
                'description' => 'Sesi terjadwal untuk '.$subjectName.'.',
                'study_date' => $date,
                'start_time' => sprintf('%02d:%02d:00', $startHour, $startMinute),
                'end_time' => sprintf('%02d:%02d:00', $endHour, $endMinute),
            ]);
        }

        /* ---------------------------------------------------------------
         | Tugas dengan status dan prioritas berbeda
         * --------------------------------------------------------------- */
        $taskPlan = [
            ['Matematika', 'Kerjakan 20 soal limit fungsi', 'high', 'done', -1],
            ['Fisika', 'Susun laporan praktikum gerak parabola', 'high', 'done', -3],
            ['Biologi', 'Rangkum materi sistem ekskresi', 'medium', 'done', -5],
            ['Bahasa Inggris', 'Hafalkan 30 kosakata baru', 'low', 'done', -7],
            ['Matematika', 'Perbaiki soal ulangan yang salah', 'medium', 'done', -10],
            ['Fisika', 'Ulangi latihan hukum Newton', 'medium', 'in_progress', 2],
            ['Biologi', 'Buat peta konsep genetika', 'low', 'in_progress', 3],
            ['Bahasa Inggris', 'Tulis esai 250 kata', 'high', 'todo', 2],
            ['Matematika', 'Diskusikan soal vektor dengan teman', 'medium', 'todo', 4],
            ['Biologi', 'Latihan soal fotosintesis', 'low', 'todo', 6],
            ['Bahasa Inggris', 'Ulangi listening section', 'medium', 'todo', null],
        ];

        foreach ($taskPlan as [$subjectName, $title, $priority, $status, $dueOffset]) {
            $subject = $subjects[$subjectName];
            $dueDate = $dueOffset === null ? null : $today->copy()->addDays($dueOffset);

            $user->studyTasks()->create([
                'study_subject_id' => $subject->id,
                'title' => $title,
                'description' => 'Tugas '.$subjectName.' dari rencana belajar mingguan.',
                'assigned_date' => $today->copy()->subDays(7),
                'due_date' => $dueDate,
                'priority' => $priority,
                'status' => $status,
                'completed_at' => $status === StudyTask::STATUS_DONE
                    ? $today->copy()->subDays(abs($dueOffset ?? 1))->setTime(20, 15)
                    : null,
            ]);
        }

        /* ---------------------------------------------------------------
         | Target belajar (harian, mingguan, bulanan).
         | `current_value` sengaja dibiarkan 0: nilainya dihitung ulang dari
         | sesi/tugas nyata oleh StudyGoalProgress di akhir seeder.
         * --------------------------------------------------------------- */
        $goalPlan = [
            ['Matematika', 'Selesaikan sesi matematika hari ini', StudyGoal::TYPE_DURATION, StudyGoal::PERIOD_DAILY, 25, 'menit', 0, 0],
            ['Bahasa Inggris', 'Tuntaskan tugas kosakata pekan lalu', StudyGoal::TYPE_TASK, StudyGoal::PERIOD_WEEKLY, 1, 'tugas', -10, -5],
            ['Matematika', 'Latihan soal matematika mingguan', StudyGoal::TYPE_DURATION, StudyGoal::PERIOD_WEEKLY, 300, 'menit', -6, 6],
            ['Fisika', 'Selesaikan latihan fisika mingguan', StudyGoal::TYPE_TASK, StudyGoal::PERIOD_WEEKLY, 5, 'tugas', -3, 4],
            ['Biologi', 'Target belajar biologi bulanan', StudyGoal::TYPE_DURATION, StudyGoal::PERIOD_MONTHLY, 1500, 'menit', -20, 10],
        ];

        foreach ($goalPlan as [$subjectName, $title, $type, $period, $target, $unit, $startOffset, $endOffset]) {
            $user->studyGoals()->create([
                'study_subject_id' => $subjects[$subjectName]->id,
                'title' => $title,
                'description' => 'Target '.$subjectName.' untuk periode '.$period.'.',
                'type' => $type,
                'period' => $period,
                'target_value' => $target,
                'current_value' => 0,
                'unit' => $unit,
                'start_date' => $today->copy()->addDays($startOffset),
                'end_date' => $today->copy()->addDays($endOffset),
            ]);
        }

        // Samakan progres target dengan aktivitas yang baru saja dibuat.
        app(StudyGoalProgress::class)->sync($user);
    }
}
