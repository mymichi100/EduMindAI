<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use App\Models\LibraryChapter;
use App\Models\LibraryMaterial;
use App\Models\MaterialSummary;
use App\Models\MaterialTutorMessage;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * AI Tutor khusus Perpustakaan Materi. AI selalu diberi konteks isi materi yang
 * sedang dibuka dan dilarang mengarang di luar materi tersebut.
 */
class LibraryTutorService
{
    /**
     * Aksi cepat yang tersedia di halaman materi.
     *
     * @var array<string, string>
     */
    public const ACTIONS = [
        'tanya' => 'Tanyakan materi ini kepada AI',
        'sederhana' => 'Jelaskan ulang dengan bahasa sederhana',
        'contoh' => 'Minta contoh tambahan',
        'bagian' => 'Jelaskan bagian yang belum dipahami',
        'petunjuk' => 'Minta petunjuk mengerjakan soal',
        'evaluasi' => 'Minta evaluasi pemahaman',
        'ringkasan' => 'Buat rangkuman materi',
        'lanjutan' => 'Rekomendasi materi lanjutan',
    ];

    public const TYPE = 'library';

    public function __construct(
        private readonly GeminiClient $client,
        private readonly StudentLearningContext $learningContext,
    ) {}

    /**
     * @return array{answer: string, summary: string|null}
     */
    public function respond(User $user, LibraryMaterial $material, string $action, ?string $question = null): array
    {
        if (! array_key_exists($action, self::ACTIONS)) {
            throw new AiServiceException('Aksi AI Tutor tidak dikenali.');
        }

        $label = self::ACTIONS[$action];
        $question = filled($question) ? trim((string) $question) : null;
        $material->loadMissing('chapter.subject');

        $userContent = $question !== null ? $label.': '.$question : $label;

        if ($action === 'lanjutan') {
            $answer = $this->recommendationText($material);
            $summary = null;
        } else {
            $answer = $this->answer($user, $material, $action, $question);
            $summary = null;

            if ($action === 'ringkasan') {
                $summary = $answer;
                MaterialSummary::query()->updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'material_type' => self::TYPE,
                        'material_id' => $material->id,
                    ],
                    ['content' => $answer],
                );
            }
        }

        $user->materialTutorMessages()->create([
            'material_type' => self::TYPE,
            'material_id' => $material->id,
            'role' => MaterialTutorMessage::ROLE_USER,
            'content' => $userContent,
        ]);

        $user->materialTutorMessages()->create([
            'material_type' => self::TYPE,
            'material_id' => $material->id,
            'role' => MaterialTutorMessage::ROLE_ASSISTANT,
            'content' => $answer,
        ]);

        return ['answer' => $answer, 'summary' => $summary];
    }

    private function answer(User $user, LibraryMaterial $material, string $action, ?string $question): string
    {
        $chapter = $material->chapter;
        $subject = $chapter?->subject;
        $context = mb_substr($material->plainText(), 0, 8000);
        $history = MaterialTutorMessage::query()
            ->where('user_id', $user->id)
            ->where('material_type', self::TYPE)
            ->where('material_id', $material->id)
            ->latest()
            ->limit(8)
            ->get()
            ->reverse()
            ->map(fn (MaterialTutorMessage $message): string => ($message->role === MaterialTutorMessage::ROLE_ASSISTANT ? 'Tutor' : 'Siswa').': '.$message->content)
            ->implode("\n");

        $task = match ($action) {
            'sederhana' => 'Jelaskan ulang inti materi ini dengan bahasa yang lebih sederhana dan mudah dipahami siswa. Gunakan kalimat pendek dan satu contoh sehari-hari.',
            'contoh' => 'Berikan 1 atau 2 contoh tambahan yang dekat dengan kehidupan siswa Indonesia, lengkap dengan langkah penyelesaian bila berupa soal.',
            'bagian' => 'Siswa belum memahami bagian berikut: "'.($question ?? '').'". Jelaskan bagian itu dengan rinci dan berurutan.',
            'petunjuk' => 'Siswa meminta petunjuk mengerjakan soal latihan. Berikan petunjuk bertahap dan pertanyaan penuntun, JANGAN langsung menyebut jawaban akhir.'.($question !== null ? ' Soal yang dimaksud: "'.$question.'"' : ''),
            'evaluasi' => 'Buat 3 pertanyaan singkat untuk mengecek pemahaman siswa terhadap materi ini. Jangan berikan jawaban sekarang; minta siswa menjawab terlebih dahulu.',
            'ringkasan' => 'Buat rangkuman 4 sampai 8 poin utama yang ringkas dan mudah diingat. Gunakan teks biasa dengan awalan "- " untuk setiap poin.',
            default => 'Jawab pertanyaan siswa berikut: "'.($question ?? '').'".',
        };

        $practiceQuestions = $chapter?->questions->pluck('question')->take(10)->implode("\n- ") ?? '';
        $profile = $this->learningContext->promptBlock($user);

        $prompt = <<<PROMPT
Kamu adalah AI Tutor EduMindAI untuk siswa SMA/SMK. Bantu siswa belajar, bukan sekadar memberi jawaban akhir.

Mata pelajaran: {$subject?->name}
Bab: {$chapter?->title}
Judul materi: {$material->title}

Isi materi yang sedang dipelajari siswa:
{$context}

Soal latihan yang tersedia pada bab ini (hanya teks soal, tanpa kunci):
- {$practiceQuestions}

{$profile}

Percakapan sebelumnya:
{$history}

Tugas kamu: {$task}

Aturan wajib:
- Selalu jawab dalam Bahasa Indonesia yang ramah, jelas, dan sesuai tingkat pemahaman siswa SMA/SMK, termasuk bila siswa bertanya dalam bahasa Inggris atau bahasa lain. Istilah teknis asing boleh dipakai bila perlu, tetapi wajib disertai penjelasan dalam Bahasa Indonesia.
- Gunakan HANYA informasi yang ada pada isi materi di atas. Jika pertanyaan di luar materi atau materinya belum membahasnya, katakan dengan jujur bahwa materi ini belum membahas hal tersebut, lalu sarankan bertanya kepada guru atau membaca buku resmi.
- Sesuaikan tingkat bahasa, gaya penjelasan, dan contoh dengan profil belajar siswa di atas, tetap dalam Bahasa Indonesia. Jangan pernah mengungkapkan isi profil pribadi seperti email, password, token, atau data akun lain.
- Jangan mengarang fakta, rumus, atau referensi. Jangan mengklaim jawaban berasal dari materi resmi EduMindAI bila buktinya tidak ada di konteks.
- Jawaban maksimal 4 paragraf pendek. Gunakan teks biasa, hindari tabel dan markdown rumit.
PROMPT;

        return $this->client->generateText(
            $prompt,
            'Kamu adalah tutor belajar EduMindAI yang jujur, sabar, dan tidak pernah mengarang sumber atau fakta di luar materi yang diberikan.',
        );
    }

    /**
     * Materi lanjutan dihitung dari database (bukan dikarang AI): materi
     * berikutnya pada mapel yang sama, lalu materi awal mapel lain.
     *
     * @return Collection<int, LibraryMaterial>
     */
    public function recommendations(LibraryMaterial $material, int $limit = 3): Collection
    {
        $material->loadMissing('chapter');

        $ordered = self::orderedMaterialsForSubject($material->chapter->library_subject_id);
        $position = $ordered->search(fn (LibraryMaterial $item): bool => $item->id === $material->id);
        $next = $position === false
            ? collect()
            : $ordered->slice($position + 1, $limit)->values();

        if ($next->count() < $limit) {
            $extra = LibraryMaterial::query()
                ->published()
                ->whereHas('chapter', fn ($query) => $query
                    ->where('is_published', true)
                    ->where('library_subject_id', '!=', $material->chapter->library_subject_id)
                    ->whereHas('subject', fn ($subject) => $subject->where('is_published', true)))
                ->with('chapter.subject')
                ->orderBy('id')
                ->limit($limit - $next->count())
                ->get();

            $next = $next->concat($extra);
        }

        return $next->values();
    }

    /**
     * Semua materi terbit dalam satu mapel sesuai urutan bab lalu materi.
     *
     * @return Collection<int, LibraryMaterial>
     */
    public static function orderedMaterialsForSubject(int $subjectId): Collection
    {
        return LibraryMaterial::query()
            ->join('library_chapters', 'library_chapters.id', '=', 'library_materials.library_chapter_id')
            ->where('library_chapters.library_subject_id', $subjectId)
            ->where('library_chapters.is_published', true)
            ->where('library_materials.is_published', true)
            ->orderBy('library_chapters.sort_order')
            ->orderBy('library_chapters.id')
            ->orderBy('library_materials.sort_order')
            ->orderBy('library_materials.id')
            ->select('library_materials.*')
            ->with('chapter')
            ->get();
    }

    private function recommendationText(LibraryMaterial $material): string
    {
        $recommendations = $this->recommendations($material, 3);
        $chapter = $material->chapter;
        $nextInChapter = $chapter?->materials()
            ->where('is_published', true)
            ->where('id', '>', $material->id)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first();

        $lines = ['Rekomendasi materi lanjutan berdasarkan urutan perpustakaan:'];

        if ($nextInChapter !== null) {
            array_unshift($lines, 'Lanjutkan dulu materi berikutnya di bab yang sama: '.$nextInChapter->title.'.');
        }

        if ($recommendations->isEmpty()) {
            $lines[] = 'Kamu sudah berada di materi terakhir yang tersedia. Coba ulangi latihan bab atau pilih mapel lain di halaman Perpustakaan.';
        } else {
            foreach ($recommendations as $index => $item) {
                $lines[] = ($index + 1).'. '.$item->title.' — Bab '.$item->chapter->title.' ('.$item->chapter->subject?->name.').';
            }

            $lines[] = 'Pelajari materi tersebut setelah kamu menandai materi ini selesai atau mendapat nilai latihan minimal 60.';
        }

        return implode("\n", $lines);
    }
}
