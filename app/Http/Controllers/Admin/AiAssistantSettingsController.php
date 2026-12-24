<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AiAssistantSettingsRequest;
use App\Models\ActivityLog;
use App\Models\AiKnowledgeEntry;
use App\Models\AiKnowledgeSearch;
use App\Models\Conversation;
use App\Models\WhatsappConversation;
use App\Services\GeminiClient;
use App\Support\AiAssistantSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AiAssistantSettingsController extends Controller
{
    public function edit(GeminiClient $gemini): View
    {
        return view('admin.ai-assistant.settings', [
            'settings' => AiAssistantSettings::all(),
            'geminiConfigured' => $gemini->isConfigured(),
            'geminiModel' => (string) config('services.gemini.model', 'gemini-3.5-flash-lite'),
            'adminWhatsappLabel' => AiAssistantSettings::adminWhatsappLabel(),
            'stats' => [
                'knowledge_total' => AiKnowledgeEntry::query()->count(),
                'knowledge_active' => AiKnowledgeEntry::query()->usable()->count(),
                'searches_30' => AiKnowledgeSearch::query()->where('created_at', '>=', now()->subDays(30))->count(),
                'escalated_web' => Conversation::query()->whereNotNull('escalated_at')->count(),
                'waiting_whatsapp' => WhatsappConversation::query()
                    ->whereIn('status', [WhatsappConversation::STATUS_WAITING, WhatsappConversation::STATUS_BOT])
                    ->count(),
            ],
        ]);
    }

    public function update(AiAssistantSettingsRequest $request): RedirectResponse
    {
        AiAssistantSettings::update([
            AiAssistantSettings::AI_ENABLED => $request->boolean('ai_enabled'),
            AiAssistantSettings::KNOWLEDGE_BASE_ENABLED => $request->boolean('knowledge_base_enabled'),
            AiAssistantSettings::ADMIN_NAME => trim((string) $request->validated('admin_name')),
            AiAssistantSettings::ADMIN_WHATSAPP => trim((string) $request->validated('admin_whatsapp')),
            AiAssistantSettings::HANDOFF_MESSAGE => (string) $request->validated('handoff_message'),
            AiAssistantSettings::MIN_CONFIDENCE => (int) $request->validated('min_confidence'),
        ]);

        ActivityLog::record('ai.settings.updated', 'Memperbarui pengaturan AI Assistant.');

        return redirect()
            ->route('admin.ai-assistant.settings.edit')
            ->with('status', 'Pengaturan AI Assistant berhasil disimpan.');
    }
}
