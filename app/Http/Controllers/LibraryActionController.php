<?php

namespace App\Http\Controllers;

use App\Models\LibraryMaterial;
use App\Models\MaterialProgress;
use App\Models\UserNotification;
use App\Services\LibraryProgressService;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LibraryActionController extends Controller
{
    public function __construct(
        private readonly LibraryProgressService $progress,
        private readonly NotificationService $notifications,
    ) {}

    public function updateProgress(Request $request, LibraryMaterial $material): RedirectResponse
    {
        LibraryController::ensurePublished($material);

        $data = $request->validate([
            'status' => ['required', 'in:in_progress,completed'],
        ]);

        $previousStatus = MaterialProgress::query()
            ->where('user_id', $request->user()->id)
            ->where('material_type', LibraryProgressService::TYPE)
            ->where('material_id', $material->id)
            ->value('status');

        $this->progress->setStatus($request->user(), $material, $data['status']);

        if ($data['status'] === MaterialProgress::STATUS_COMPLETED && $previousStatus !== MaterialProgress::STATUS_COMPLETED) {
            $this->notifications->sendTo(
                $request->user(),
                UserNotification::TYPE_MATERIAL,
                'Materi selesai dipelajari',
                'Kamu menyelesaikan materi "'.$material->title.'".',
                route('library.material', $material, false),
            );
        }

        return back()->with('status', $data['status'] === MaterialProgress::STATUS_COMPLETED
            ? 'Materi ditandai selesai. Progres belajarmu tersimpan di akun.'
            : 'Materi ditandai sedang dipelajari.');
    }

    public function toggleFavorite(Request $request, LibraryMaterial $material): RedirectResponse
    {
        LibraryController::ensurePublished($material);

        $active = $this->progress->toggleFavorite($request->user(), $material);

        return back()->with('status', $active
            ? 'Materi ditambahkan ke favorit.'
            : 'Materi dihapus dari favorit.');
    }

    public function addTime(Request $request, LibraryMaterial $material): JsonResponse
    {
        LibraryController::ensurePublished($material);

        $data = $request->validate([
            'seconds' => ['required', 'integer', 'min:1', 'max:300'],
        ]);

        $added = $this->progress->addTime($request->user(), $material, (int) $data['seconds']);

        return response()->json([
            'added' => $added,
            'total' => (int) $request->user()->materialProgress()
                ->where('material_type', LibraryProgressService::TYPE)
                ->where('material_id', $material->id)
                ->value('time_spent_seconds'),
        ]);
    }
}
