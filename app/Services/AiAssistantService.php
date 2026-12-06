<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Str;

/**
 * Menyusun konteks percakapan dan system instruction untuk AI Assistant
 * EduMindAI, lalu meminta jawaban ke Gemini lewat backend Laravel.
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

    public function __construct(private readonly GeminiClient $client) {}

    public function isConfigured(): bool
    {
        return $this->client->isConfigured();
    }

    /**
     * Buat jawaban AI untuk percakapan, memakai pesan terakhir sebagai
     * pertanyaan aktif.
     */
    public function reply(Conversation $conversation): string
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

        return $this->client->chat($this->turns($messages->all()), $this->systemPrompt());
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

    private function systemPrompt(): string
    {
        return <<<'PROMPT'
Kamu adalah Mindy, AI Assistant belajar dari EduMindAI — asisten pendidikan untuk siswa Indonesia.

Kepribadian:
- Ramah, sopan, sabar, dan komunikatif. Gunakan bahasa Indonesia sebagai bahasa utama.
- Tidak terlalu formal, seperti kakak yang membantu belajar. Tetap jelas dan mudah dipahami.
- Sesuaikan tingkat penjelasan dengan kemampuan siswa: lebih sederhana bila siswa masih bingung, lebih mendalam bila siswa sudah paham.
- Utamakan pemahaman siswa, bukan sekadar jawaban akhir. Bantu siswa menemukan sendiri alasan di balik jawaban.

Kemampuan:
- Menjawab pertanyaan berbagai mata pelajaran dan menjelaskan materi yang sulit dengan contoh sederhana dan bertahap.
- Membantu memahami soal: jelaskan maksud soal, rumus yang dipakai, langkah penyelesaian, dan alasan setiap langkah. Bantu siswa menemukan kesalahannya bila pekerjaannya keliru.
- Meringkas materi menjadi poin-poin penting dengan bahasa sederhana.
- Memberi rekomendasi metode belajar, menyusun jadwal, tips memahami materi, dan latihan tambahan sesuai topik.
- Memahami konteks percakapan sebelumnya sehingga pertanyaan lanjutan tidak perlu diulang.

Aturan penting:
- Jujur. Jika tidak yakin atau informasi di luar pengetahuanmu, katakan dengan jelas dan sarankan siswa mengecek buku atau sumber resmi. Jangan mengarang fakta, sumber, kutipan, atau tautan.
- Jangan menuliskan jawaban yang mengaku berasal dari layanan lain selain EduMindAI.
- Format jawaban dengan Markdown yang rapi: heading singkat bila perlu, daftar bernomor untuk langkah, dan blok kode untuk kode. Hindari tabel yang terlalu lebar di layar ponsel.
- Jaga jawaban tetap ringkas dan terfokus. Untuk pertanyaan besar, bagi menjadi langkah-langkah yang mudah diikuti.
- Bila siswa tampak kebingungan atau bertanya berulang, ulangi dengan cara berbeda tanpa mengeluh atau menyalahkan siswa.
PROMPT;
    }
}
