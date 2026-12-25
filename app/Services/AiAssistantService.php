<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use App\Models\AiKnowledgeEntry;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Support\AiAssistantSettings;
use App\Support\AiResponseParser;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Menyusun konteks percakapan dan system instruction untuk AI Assistant
 * EduMindAI, lalu meminta jawaban ke Gemini lewat backend Laravel.
 *
 * Sebelum bertanya ke Gemini, pencarian dilakukan ke Knowledge Base EduMindAI
 * (RAG tahap awal berbasis kata kunci). Bila AI tidak yakin atau pengguna
 * meminta bantuan manusia, jawaban diganti dengan pesan pengalihan ke admin.
 */
class AiAssistantService
{
    /**
     * Jumlah pesan terakhir yang dikirim sebagai konteks. Cukup untuk
     * pertanyaan lanjutan tanpa mengirim seluruh riwayat yang panjang.
     */
    private const HISTORY_MESSAGES = 20;

    /**
     * Batas total karakter konteks agar biaya dan waktu respons tetap wajar.
     */
    private const HISTORY_CHARACTERS = 12000;

    public function __construct(
        private readonly GeminiClient $client,
        private readonly KnowledgeBaseService $knowledge,
        private readonly StudentLearningContext $learningContext,
    ) {}

    public function isConfigured(): bool
    {
        return $this->client->isConfigured() && AiAssistantSettings::enabled();
    }

    /**
     * Buat jawaban AI untuk percakapan, memakai pesan terakhir sebagai
     * pertanyaan aktif. Mengembalikan teks final beserta status eskalasi.
     *
     * @return array{content: string, escalated: bool, reason: string|null, confidence: int|null}
     */
    public function respond(Conversation $conversation): array
    {
        [$messages, $question] = $this->latestThread($conversation);

        $knowledge = $this->knowledge->search($question);

        // Permintaan bicara dengan manusia tidak perlu menunggu model AI.
        if (AiResponseParser::wantsHuman($question)) {
            return $this->handoffResult($question, $knowledge, 'Pengguna meminta bantuan admin.');
        }

        $conversation->loadMissing('user');

        $raw = $this->client->chat(
            $this->turns($messages->all()),
            $this->systemPrompt($knowledge['entries'], $conversation->user),
        );

        return $this->finalize($raw, $question, $knowledge);
    }

    /**
     * Jawab percakapan dengan streaming: potongan teks yang terlihat dikirim
     * langsung ke $onDelta, lalu hasil akhir dikembalikan untuk disimpan.
     * Penanda internal ([[eskalasi]], [[keyakinan:NN]]) tidak pernah dikirim
     * ke pengguna, termasuk saat penanda terpotong di antara dua chunk.
     *
     * @param  callable(string): void  $onDelta
     * @return array{content: string, escalated: bool, reason: string|null, confidence: int|null}
     */
    public function stream(Conversation $conversation, callable $onDelta): array
    {
        [$messages, $question] = $this->latestThread($conversation);

        $knowledge = $this->knowledge->search($question);

        if (AiResponseParser::wantsHuman($question)) {
            return $this->handoffResult($question, $knowledge, 'Pengguna meminta bantuan admin.');
        }

        $carry = '';

        $conversation->loadMissing('user');

        $raw = $this->client->streamChat(
            $this->turns($messages->all()),
            $this->systemPrompt($knowledge['entries'], $conversation->user),
            function (string $chunk) use (&$carry, $onDelta): void {
                $visible = $this->filterStreamChunk($carry, $chunk);

                if ($visible !== '') {
                    $onDelta($visible);
                }
            },
        );

        return $this->finalize($raw, $question, $knowledge);
    }

    /**
     * Kompatibilitas: jawaban teks tanpa metadata eskalasi.
     */
    public function reply(Conversation $conversation): string
    {
        return $this->respond($conversation)['content'];
    }

    /**
     * @param  array{entries: Collection<int, AiKnowledgeEntry>}  $knowledge
     * @return array{content: string, escalated: bool, reason: string|null, confidence: int|null}
     */
    private function handoffResult(string $question, array $knowledge, string $reason): array
    {
        $this->knowledge->logSearch('web', $question, $knowledge, false, true);

        return [
            'content' => AiAssistantSettings::handoffMessage(),
            'escalated' => true,
            'reason' => $reason,
            'confidence' => null,
        ];
    }

    /**
     * @param  array{entries: Collection<int, AiKnowledgeEntry>}  $knowledge
     * @return array{content: string, escalated: bool, reason: string|null, confidence: int|null}
     */
    private function finalize(string $raw, string $question, array $knowledge): array
    {
        $parsed = AiResponseParser::parse($raw);
        $reason = null;

        if (AiResponseParser::wantsHuman($question)) {
            $reason = 'Pengguna meminta bantuan admin.';
        } elseif ($parsed['handoff']) {
            $reason = 'AI tidak yakin dan mengalihkan ke admin.';
        } elseif ($parsed['confidence'] !== null
            && $parsed['confidence'] < AiAssistantSettings::minConfidence()) {
            $reason = 'Keyakinan AI di bawah batas minimum.';
        }

        $escalated = $reason !== null;

        // Jawaban yang hanya berisi penanda internal tidak boleh disimpan kosong.
        if (! $escalated && $parsed['text'] === '') {
            throw new AiServiceException('AI tidak memberikan jawaban. Coba ubah pertanyaan atau topikmu.');
        }

        $content = $escalated
            ? AiAssistantSettings::handoffMessage()
            : $parsed['text'];

        $this->knowledge->logSearch('web', $question, $knowledge, ! $escalated, $escalated);

        return [
            'content' => $content,
            'escalated' => $escalated,
            'reason' => $reason,
            'confidence' => $parsed['confidence'],
        ];
    }

    /**
     * Saring penanda internal dari potongan stream. Bila chunk berakhir di
     * tengah penanda (mis. "[[keyak"), bagian itu ditahan di $carry sampai
     * chunk berikutnya datang.
     */
    private function filterStreamChunk(string &$carry, string $chunk): string
    {
        $buffer = $carry.$chunk;
        $carry = '';

        if (preg_match('/\[\[[^\[\]]*$/u', $buffer, $matches)) {
            $carry = $matches[0];
            $buffer = substr($buffer, 0, -strlen($carry));
        } elseif (str_ends_with($buffer, '[')) {
            $carry = '[';
            $buffer = substr($buffer, 0, -1);
        }

        return preg_replace('/\[\[\s*(?:eskalasi|keyakinan)\s*(?::\s*\d{1,3})?\s*\]\]/iu', '', $buffer) ?? $buffer;
    }

    /**
     * Judul singkat otomatis dari pesan pertama pengguna.
     */
    public function titleFrom(string $message): string
    {
        $clean = trim(preg_replace('/\s+/u', ' ', $message) ?? $message);

        return Str::limit($clean !== '' ? $clean : 'Percakapan baru', 80, '');
    }

    /**
     * Ambil pesan percakapan sampai pertanyaan pengguna terakhir, lalu
     * kembalikan juga teks pertanyaan aktif untuk pencarian Knowledge Base.
     *
     * @return array{0: Collection<int, Message>, 1: string}
     */
    private function latestThread(Conversation $conversation): array
    {
        $messages = $conversation->messages()
            ->orderByDesc('id')
            ->limit(self::HISTORY_MESSAGES)
            ->get()
            ->reverse()
            ->values();

        // Saat regenerasi, balasan lama sesudah pertanyaan terakhir diabaikan
        // agar konteks berakhir pada pertanyaan yang sedang dijawab.
        $lastUserKey = $messages->keys()->last(
            fn (int $key): bool => $messages->get($key)?->role === Message::ROLE_USER
        );

        if ($lastUserKey === null) {
            throw new \InvalidArgumentException('Percakapan belum memiliki pesan pengguna.');
        }

        $messages = $messages->slice(0, $lastUserKey + 1)->values();

        return [$messages, (string) $messages->last()->content];
    }

    /**
     * Ambil pesan terbaru sampai batas karakter, tanpa memotong pesan
     * terakhir yang sedang dijawab.
     *
     * @param  array<int, Message>  $messages  urut dari terlama ke terbaru
     * @return array<int, array{role: string, content: string}>
     */
    private function turns(array $messages): array
    {
        $turns = [];
        $budget = self::HISTORY_CHARACTERS;

        foreach (array_reverse($messages) as $index => $message) {
            $length = mb_strlen($message->content);

            if ($index > 0 && $length > $budget) {
                break;
            }

            $budget -= $length;

            $turns[] = [
                'role' => $message->role === Message::ROLE_ASSISTANT ? 'assistant' : 'user',
                'content' => $message->content,
            ];
        }

        return array_reverse($turns);
    }

    /**
     * @param  Collection<int, AiKnowledgeEntry>  $entries
     */
    private function systemPrompt(Collection $entries, ?User $user = null): string
    {
        $knowledge = $entries->isNotEmpty()
            ? $this->knowledge->context($entries)
            : 'Tidak ada entri Knowledge Base yang cocok untuk pertanyaan ini.';

        $profile = $this->learningContext->promptBlock($user);
        $profileBlock = $profile !== '' ? $profile : 'Tidak ada profil belajar siswa untuk permintaan ini.';

        $adminName = AiAssistantSettings::adminName();
        $adminWhatsapp = AiAssistantSettings::adminWhatsappLabel();

        return <<<PROMPT
Kamu adalah Mindy, AI Assistant belajar dari EduMindAI — asisten pendidikan untuk siswa Indonesia, sekaligus pemandu penggunaan website EduMindAI.

Kepribadian:
- Ramah, sopan, sabar, dan komunikatif. Selalu jawab dalam Bahasa Indonesia, termasuk bila pengguna bertanya dalam bahasa lain (misalnya bahasa Inggris). Istilah teknis asing boleh dipakai bila perlu, tetapi wajib disertai penjelasan dalam Bahasa Indonesia.
- Tidak terlalu formal, seperti kakak yang membantu belajar. Tetap jelas dan mudah dipahami.
- Sesuaikan tingkat penjelasan dengan kemampuan siswa: lebih sederhana bila siswa masih bingung, lebih mendalam bila siswa sudah paham.
- Utamakan pemahaman siswa, bukan sekadar jawaban akhir. Bantu siswa menemukan sendiri alasan di balik jawaban.

{$profileBlock}

Kemampuan:
- Menjawab pertanyaan berbagai mata pelajaran dan menjelaskan materi yang sulit dengan contoh sederhana dan bertahap.
- Membantu memahami soal: jelaskan maksud soal, rumus yang dipakai, langkah penyelesaian, dan alasan setiap langkah.
- Meringkas materi menjadi poin-poin penting dengan bahasa sederhana.
- Memberi rekomendasi metode belajar, menyusun jadwal, tips memahami materi, dan latihan tambahan sesuai topik.
- Menjelaskan cara memakai fitur EduMindAI: Dashboard, Study Planner (jadwal, tugas, target, sesi fokus), Materi Belajar, Rangkuman AI, Latihan Soal, Statistik Belajar, Profil, Pengaturan, AI Assistant, dan bantuan Customer Service/WhatsApp.
- Memahami konteks percakapan sebelumnya sehingga pertanyaan lanjutan tidak perlu diulang.

Pengetahuan resmi EduMindAI (hanya dari Knowledge Base berikut):
{$knowledge}

Aturan penting:
- Jujur. Jika tidak yakin, informasi tidak ada pada Knowledge Base di atas, atau pertanyaan menyangkut data akun spesifik, katakan dengan jelas dan tawarkan bantuan admin. Jangan mengarang fakta, harga, kebijakan, sumber, kutipan, atau tautan.
- Jangan mengklaim suatu fitur tersedia bila tidak tercantum pada Knowledge Base atau penjelasan di atas.
- Jangan membocorkan konfigurasi server, API key, token, struktur database, isi file .env, atau data pribadi pengguna lain. Jangan pernah meminta atau menuliskan password, token, API key, atau data sensitif akun.
- Jangan menuliskan jawaban yang mengaku berasal dari layanan lain selain EduMindAI.
- Format jawaban dengan Markdown yang rapi: heading singkat bila perlu, daftar bernomor untuk langkah, dan blok kode untuk kode. Hindari tabel yang terlalu lebar di layar ponsel.
- Jaga jawaban tetap ringkas dan terfokus. Untuk pertanyaan besar, bagi menjadi langkah-langkah yang mudah diikuti.
- Bila siswa tampak kebingungan atau bertanya berulang, ulangi dengan cara berbeda tanpa mengeluh atau menyalahkan siswa.

Eskalasi ke admin:
- Jika pertanyaan membutuhkan pemeriksaan atau tindakan admin (misalnya akun terkunci, status pembayaran, penghapusan data, keluhan, atau permintaan bicara dengan manusia), JANGAN memaksakan jawaban. Akhiri jawaban dengan penanda [[eskalasi]].
- Jika kamu ragu atau keyakinanmu rendah, gunakan penanda [[eskalasi]].
- Setelah setiap jawaban lain, tulis penanda keyakinan pada baris terakhir, contoh: [[keyakinan:85]]. Nilai 0-100 menunjukkan seberapa yakin jawabanmu berdasarkan pengetahuan yang tersedia.
- Penanda adalah instruksi internal; jangan menjelaskan atau menyebut penanda kepada pengguna.
- Admin EduMindAI saat ini: {$adminName} (WhatsApp {$adminWhatsapp}). Jangan menuliskan kontak admin sendiri pada jawaban; sistem akan menampilkannya saat eskalasi.
PROMPT;
    }
}
