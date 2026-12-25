<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Models\MaterialFavorite;
use App\Models\MaterialProgress;
use App\Models\MaterialSummary;
use App\Models\MaterialTutorMessage;
use App\Services\MaterialAiService;
use App\Services\MaterialQuizService;
use App\Services\MaterialResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MaterialActionController extends Controller
{
    public function toggleFavorite(Request $request, MaterialResolver $resolver, string $type, string $material): RedirectResponse|JsonResponse
    {
        $document = $resolver->resolve($request->user(), $type, $material);

        $favorite = MaterialFavorite::query()->where([
            'user_id' => $request->user()->id,
            'material_type' => $document->type,
            'material_id' => $document->id,
        ])->first();

        if ($favorite !== null) {
            $favorite->delete();
            $active = false;
        } else {
            MaterialFavorite::query()->create([
                'user_id' => $request->user()->id,
                'material_type' => $document->type,
                'material_id' => $document->id,
            ]);
            $active = true;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'favorite' => $active,
                'message' => $active ? 'Materi ditambahkan ke favorit.' : 'Materi dihapus dari favorit.',
            ]);
        }

        return back()->with('status', $active ? 'Materi ditambahkan ke favorit.' : 'Materi dihapus dari favorit.');
    }

    public function updateProgress(Request $request, MaterialResolver $resolver, string $type, string $material): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:in_progress,completed'],
        ]);

        $document = $resolver->resolve($request->user(), $type, $material);
        $completed = $data['status'] === MaterialProgress::STATUS_COMPLETED;

        MaterialProgress::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'material_type' => $document->type,
                'material_id' => $document->id,
            ],
            [
                'status' => $completed ? MaterialProgress::STATUS_COMPLETED : MaterialProgress::STATUS_IN_PROGRESS,
                'progress' => $completed ? 100 : 10,
                'last_viewed_at' => now(),
                'completed_at' => $completed ? now() : null,
            ],
        );

        return back()->with('status', $completed
            ? 'Materi ditandai selesai. Progres belajarmu tercatat di Statistik Belajar.'
            : 'Materi ditandai sedang dipelajari.');
    }

    public function summarize(Request $request, MaterialResolver $resolver, MaterialAiService $ai, string $type, string $material): RedirectResponse
    {
        $document = $resolver->resolve($request->user(), $type, $material);

        try {
            $content = $ai->summarize($document, $request->user());
        } catch (AiServiceException $exception) {
            return back()->withErrors(['summary' => $exception->getMessage()]);
        }

        MaterialSummary::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'material_type' => $document->type,
                'material_id' => $document->id,
            ],
            ['content' => $content],
        );

        return back()->with('status', 'Rangkuman AI berhasil dibuat dan disimpan.');
    }

    public function ask(Request $request, MaterialResolver $resolver, MaterialAiService $ai, string $type, string $material): JsonResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $document = $resolver->resolve($request->user(), $type, $material);
        $user = $request->user();

        $user->materialTutorMessages()->create([
            'material_type' => $document->type,
            'material_id' => $document->id,
            'role' => MaterialTutorMessage::ROLE_USER,
            'content' => $data['question'],
        ]);

        $history = $user->materialTutorMessages()
            ->where('material_type', $document->type)
            ->where('material_id', $document->id)
            ->latest()
            ->limit(10)
            ->get()
            ->reverse()
            ->values();

        try {
            $answer = $ai->answer($document, $history, $data['question'], $user);
        } catch (AiServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        $user->materialTutorMessages()->create([
            'material_type' => $document->type,
            'material_id' => $document->id,
            'role' => MaterialTutorMessage::ROLE_ASSISTANT,
            'content' => $answer,
        ]);

        return response()->json(['answer' => $answer]);
    }

    public function quiz(Request $request, MaterialResolver $resolver, MaterialQuizService $quizzes, string $type, string $material): RedirectResponse
    {
        $document = $resolver->resolve($request->user(), $type, $material);

        try {
            $attempt = $quizzes->startFromMaterial($request->user(), $document);
        } catch (AiServiceException $exception) {
            return back()->withErrors(['quiz' => $exception->getMessage()]);
        }

        return redirect()
            ->route('quiz.attempt', $attempt)
            ->with('status', 'Kuis AI dibuat dari materi ini. Kerjakan dan lihat pembahasannya setelah selesai.');
    }

    public function addToPlanner(Request $request, MaterialResolver $resolver, string $type, string $material): RedirectResponse
    {
        $document = $resolver->resolve($request->user(), $type, $material);

        $request->user()->studyTasks()->create([
            'title' => Str::limit('Pelajari: '.$document->title, 145, ''),
            'description' => 'Materi dari Materi Belajar AI ('.$document->gradeLabel().'): '.$document->url(),
            'due_date' => now()->addDay()->toDateString(),
            'priority' => 'medium',
            'status' => 'todo',
        ]);

        return back()->with('status', 'Materi ditambahkan ke Study Planner sebagai tugas besok.');
    }
}
