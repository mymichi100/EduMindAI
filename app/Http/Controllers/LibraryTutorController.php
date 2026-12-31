<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Models\LibraryMaterial;
use App\Services\LibraryTutorService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LibraryTutorController extends Controller
{
    public function ask(Request $request, LibraryMaterial $material, LibraryTutorService $tutor): JsonResponse
    {
        LibraryController::ensurePublished($material);

        $data = $request->validate([
            'action' => ['required', Rule::in(array_keys(LibraryTutorService::ACTIONS))],
            'question' => ['nullable', 'string', 'max:1000'],
        ]);

        $action = (string) $data['action'];
        $question = filled($data['question'] ?? null) ? trim((string) $data['question']) : null;

        if (in_array($action, ['tanya', 'bagian'], true) && ($question === null || mb_strlen($question) < 3)) {
            return response()->json([
                'message' => 'Tulis pertanyaanmu terlebih dahulu (minimal 3 karakter).',
                'errors' => ['question' => ['Tulis pertanyaanmu terlebih dahulu (minimal 3 karakter).']],
            ], 422);
        }

        try {
            $result = $tutor->respond($request->user(), $material, $action, $question);
        } catch (AiServiceException $exception) {
            return response()->json(['message' => $exception->getMessage()], 503);
        }

        return response()->json($result);
    }
}
