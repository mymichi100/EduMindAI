<?php

namespace App\Http\Controllers;

use App\Exceptions\AiServiceException;
use App\Services\GuestAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GuestAssistantController extends Controller
{
    private const MAX_MESSAGE_LENGTH = 1000;

    public function send(Request $request, GuestAssistantService $assistant): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:'.self::MAX_MESSAGE_LENGTH],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*' => ['array'],
            'history.*.role' => ['required', 'string', 'in:user,assistant'],
            'history.*.content' => ['required', 'string', 'max:4000'],
        ], [
            'message.required' => 'Tulis pertanyaanmu terlebih dahulu.',
            'message.string' => 'Pertanyaan tidak valid.',
            'message.max' => 'Pertanyaan terlalu panjang. Maksimal 1.000 karakter.',
            'history.max' => 'Riwayat percakapan terlalu panjang. Hapus chat lalu coba lagi.',
        ]);

        $message = trim($data['message']);

        if ($message === '') {
            return response()->json([
                'message' => 'Pertanyaan tidak boleh hanya berisi spasi.',
            ], 422);
        }

        if (! $assistant->isConfigured()) {
            return response()->json([
                'message' => 'Asisten AI sedang tidak tersedia. Silakan coba beberapa saat lagi.',
            ], 503);
        }

        try {
            $reply = $assistant->reply($message, $data['history'] ?? []);
        } catch (AiServiceException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'retryable' => true,
            ], 503);
        }

        return response()->json([
            'reply' => $reply,
            'time' => now()->format('H:i'),
        ]);
    }
}
