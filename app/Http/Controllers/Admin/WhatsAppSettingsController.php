<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WhatsappConversation;
use App\Services\GeminiClient;
use App\Services\WhatsApp\WhatsAppClient;
use Illuminate\Http\JsonResponse;

/**
 * Pengaturan WhatsApp untuk frontend. Token, App Secret, dan verify token
 * TIDAK pernah dikembalikan — hanya status konfigurasi dan nilai non-rahasia.
 */
class WhatsAppSettingsController extends Controller
{
    public function __invoke(WhatsAppClient $client, GeminiClient $gemini): JsonResponse
    {
        $phoneNumberId = (string) config('services.whatsapp.phone_number_id');
        $health = $client->connectionStatus();

        return response()->json([
            'data' => [
                'configured' => $client->isConfigured(),
                'connection_ok' => $health['ok'],
                'connection_state' => $health['state'],
                'connection_error_code' => $health['error_code'],
                'connection_message' => $health['message'],
                'connection_checked_at' => $health['checked_at'],
                'ai_configured' => $gemini->isConfigured(),
                'ai_enabled' => (bool) config('services.whatsapp.ai_enabled', true),
                'phone_number_id' => $phoneNumberId !== '' ? $this->mask($phoneNumberId) : null,
                'graph_version' => (string) config('services.whatsapp.graph_version', 'v26.0'),
                'webhook_url' => url('/api/webhooks/whatsapp'),
                'verify_token_set' => filled(config('services.whatsapp.verify_token')),
                'app_secret_set' => filled(config('services.whatsapp.app_secret')),
                'ai_daily_limit' => (int) config('services.whatsapp.ai_daily_limit', 100),
                'ai_hourly_limit_per_contact' => (int) config('services.whatsapp.ai_hourly_limit_per_contact', 20),
                'service_window_hours' => WhatsappConversation::SERVICE_WINDOW_HOURS,
                'max_text_length' => (int) config('services.whatsapp.max_text_length', 4096),
            ],
        ]);
    }

    private function mask(string $value): string
    {
        $length = strlen($value);

        if ($length <= 4) {
            return str_repeat('•', $length);
        }

        return str_repeat('•', $length - 4).substr($value, -4);
    }
}
