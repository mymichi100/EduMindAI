<?php

namespace App\Services;

use App\Exceptions\AiServiceException;
use App\Models\LearningMaterial;
use App\Models\MaterialCategory;
use App\Models\MaterialTutorMessage;
use App\Models\StudyMaterial;
use App\Models\User;
use App\Support\MaterialDocument;
use Illuminate\Support\Collection;

/**
 * Menyusun prompt dan menormalkan hasil Gemini untuk semua kebutuhan fitur
 * Materi Belajar: generator materi, rangkuman, AI Tutor, dan kuis.
 */
class MaterialAiService
{
    public function __construct(
        private readonly GeminiClient $client,
        private readonly StudentLearningContext $learningContext,
    ) {}

    /**
     * @param  array{topic: string, grade_level: string, class_level?: string|null, depth: string}  $input
     */
    public function generateMaterial(User $user, MaterialCategory $category, array $input): StudyMaterial
    {
        $gradeLabel = LearningMaterial::GRADE_LEVELS[$input['grade_level']] ?? $input['grade_level'];
        $depthLabel = StudyMaterial::DEPTHS[$input['depth']] ?? $input['depth'];
        $classLevel = $input['class_level'] ?? null;
        $profile = $this->learningContext->promptBlock($user);

        $prompt = <<<PROMPT
Buat satu materi pembelajaran lengkap dalam Bahasa Indonesia untuk siswa.

Mata pelajaran: {$category->name}
Jenjang: {$gradeLabel}
Kelas: {$classLevel}
Topik: {$input['topic']}
Kedalaman: {$depthLabel}

{$profile}

Aturan:
- Sesuaikan bahasa, istilah, dan panjang pembahasan dengan jenjang/kelas siswa.
- Jelaskan konsep dasar sebelum pembahasan lanjutan.
- Jangan mengarang sumber, kutipan, atau referensi. Bila ada hal yang tidak pasti, tulis keterangan bahwa perlu dicek pada buku/ajar resmi.
- Contoh soal harus disertai langkah pembahasan yang jelas.
- Hindari tabel dan markdown rumit.

Balas HANYA dengan JSON valid berstruktur:
{
  "title": "judul materi yang spesifik",
  "description": "2-3 kalimat ringkasan materi",
  "objectives": ["tujuan pembelajaran 1", "..."],
  "sections": [{"heading": "judul subbab", "body": "pembahasan lengkap beberapa paragraf"}],
  "examples": [{"question": "contoh soal", "answer": "pembahasan langkah demi langkah"}],
  "applications": ["contoh penerapan dalam kehidupan sehari-hari"],
  "key_points": ["poin penting yang harus diingat"],
  "conclusion": "kesimpulan pembelajaran"
}
PROMPT;

        $data = $this->client->generateJson($prompt, null, $this->systemPrompt());

        $title = $this->text($data['title'] ?? null) ?: $input['topic'];
        $content = [
            'objectives' => $this->stringList($data['objectives'] ?? []),
            'sections' => $this->sections($data['sections'] ?? []),
            'examples' => $this->examples($data['examples'] ?? []),
            'applications' => $this->stringList($data['applications'] ?? []),
            'key_points' => $this->stringList($data['key_points'] ?? []),
            'conclusion' => $this->text($data['conclusion'] ?? null),
        ];

        if ($content['sections'] === []) {
            throw new AiServiceException('AI belum menghasilkan pembahasan materi. Coba lagi dengan topik yang lebih spesifik.');
        }

        return $user->studyMaterials()->create([
            'material_category_id' => $category->id,
            'title' => mb_substr($title, 0, 180),
            'topic' => mb_substr($input['topic'], 0, 180),
            'description' => $this->text($data['description'] ?? null) ?: null,
            'grade_level' => $input['grade_level'],
            'class_level' => $classLevel,
            'depth' => $input['depth'],
            'content' => $content,
            'status' => 'siap',
        ]);
    }

    /**
     * Buat draf materi terstruktur untuk formulir admin. Hasil tidak disimpan
     * ke database; admin tetap memeriksa dan menyunting sebelum menyimpan.
     *
     * @param  array{topic: string, category?: string|null, context?: string|null}  $input
     * @return array{title: string, description: string, content: array<string, mixed>}
     */
    public function draftLibraryMaterial(array $input): array
    {
        $topic = trim((string) ($input['topic'] ?? ''));
        $category = trim((string) ($input['category'] ?? '')) ?: 'Umum';
        $context = trim((string) ($input['context'] ?? ''));
        $contextBlock = $context !== ''
            ? "\nIsi materi yang sudah ada sebagai bahan rujukan (lengkapi dan rapikan, jangan menyalin mentah):\n" . mb_substr($context, 0, 12000) . "\n"
            : '';

        $prompt = <<<PROMPT
Buat draf materi pembelajaran lengkap dalam Bahasa Indonesia untuk siswa SMA/SMK.

Topik: {$topic}
Kategori: {$category}
{$contextBlock}
Aturan:
- Selalu gunakan Bahasa Indonesia yang jelas, edukatif, dan sesuai tingkat pemahaman siswa SMA/SMK.
- Jangan mengarang fakta, rumus, angka, atau referensi. Jika ada hal yang belum pasti, tulis bahwa perlu dicek pada buku resmi.
- Isi materi harus benar-benar lengkap, bukan satu atau dua paragraf.
- theory berisi 3 sampai 5 subbab; setiap subbab memiliki heading dan body berisi beberapa paragraf penjelasan.
- examples berisi 2 sampai 3 contoh soal beserta pembahasan langkah demi langkah.
- applications berisi 3 sampai 4 contoh penerapan dalam kehidupan sehari-hari siswa Indonesia.
- summary berisi rangkuman atau kesimpulan 1 sampai 2 paragraf.
- references hanya berisi sumber kredibel yang nyata (misalnya buku kurikulum resmi Kemendikdasmen/BSKAP); jika ragu, kosongkan daftar references.

Balas HANYA dengan JSON valid berstruktur berikut:
{
  "title": "judul materi yang spesifik",
  "description": "deskripsi singkat 1-2 kalimat",
  "objectives": ["tujuan pembelajaran 1", "..."],
  "competencies": ["kompetensi 1", "..."],
  "introduction": "paragraf pengantar",
  "theory": [{"heading": "judul subbab", "body": "pembahasan lengkap"}],
  "key_terms": [{"term": "istilah", "definition": "penjelasan istilah"}],
  "applications": ["contoh penerapan 1", "..."],
  "examples": [{"question": "contoh soal", "answer": "pembahasan langkah demi langkah"}],
  "common_mistakes": ["kesalahan umum 1", "..."],
  "summary": "rangkuman dan kesimpulan",
  "references": ["sumber bacaan kredibel"]
}
PROMPT;

        $data = $this->client->generateJson($prompt, null, $this->systemPrompt());

        $content = [
            'objectives' => $this->stringList($data['objectives'] ?? []),
            'competencies' => $this->stringList($data['competencies'] ?? []),
            'introduction' => $this->text($data['introduction'] ?? null),
            'theory' => $this->sections($data['theory'] ?? []),
            'key_terms' => $this->terms($data['key_terms'] ?? []),
            'applications' => $this->stringList($data['applications'] ?? []),
            'examples' => $this->examples($data['examples'] ?? []),
            'common_mistakes' => $this->stringList($data['common_mistakes'] ?? []),
            'summary' => $this->text($data['summary'] ?? null),
            'references' => $this->stringList($data['references'] ?? []),
        ];

        if ($content['theory'] === [] && $content['introduction'] === '') {
            throw new AiServiceException('AI belum menghasilkan isi materi. Coba lagi dengan topik yang lebih spesifik.');
        }

        $title = $this->text($data['title'] ?? null) ?: $topic;

        return [
            'title' => mb_substr($title, 0, 180),
            'description' => mb_substr($this->text($data['description'] ?? null), 0, 2000),
            'content' => $content,
        ];
    }

    public function summarize(MaterialDocument $document, ?User $user = null): string
    {
        $context = $document->aiContext();
        $profile = $this->learningContext->promptBlock($user);

        $prompt = <<<PROMPT
Buat rangkuman materi berikut dalam Bahasa Indonesia.

Materi: {$document->title}
Mata pelajaran: {$document->category}
Jenjang: {$document->gradeLabel()}

{$profile}

Isi materi:
{$context}

Aturan:
- Tulis rangkuman 4-8 poin utama yang ringkas dan mudah diingat.
- Sertakan satu kalimat pengantar dan satu kalimat kesimpulan.
- Gunakan teks biasa dengan awalan "- " untuk setiap poin (tanpa tabel/markdown lain).
- Jangan menambah informasi yang tidak ada pada materi dan jangan mengarang referensi.
PROMPT;

        return $this->client->generateText($prompt, $this->systemPrompt());
    }

    /**
     * @param  Collection<int, MaterialTutorMessage>  $history
     */
    public function answer(MaterialDocument $document, Collection $history, string $question, ?User $user = null): string
    {
        $conversation = $history
            ->take(-8)
            ->map(fn ($message): string => ($message->role === 'assistant' ? 'Tutor' : 'Siswa').': '.$message->content)
            ->implode("\n");
        $profile = $this->learningContext->promptBlock($user);

        $prompt = <<<PROMPT
Kamu adalah AI Tutor EduMindAI. Jawab pertanyaan siswa HANYA berdasarkan materi yang sedang dibuka.

Materi: {$document->title}
Mata pelajaran: {$document->category}
Jenjang: {$document->gradeLabel()}

{$profile}

Isi materi:
{$document->aiContext()}

Percakapan sebelumnya:
{$conversation}

Pertanyaan siswa: {$question}

Aturan:
- Selalu jawab dalam Bahasa Indonesia yang ramah dan sesuai jenjang siswa, termasuk bila pertanyaan memakai bahasa Inggris. Istilah teknis asing boleh dipakai bila perlu, tetapi wajib disertai penjelasan dalam Bahasa Indonesia.
- Jika siswa meminta penjelasan lebih sederhana atau contoh tambahan, berikan dengan bahasa yang lebih mudah.
- Jika pertanyaan di luar cakupan materi, katakan dengan jujur bahwa hal itu di luar materi ini, lalu arahkan kembali ke topik.
- Jangan mengarang referensi atau sumber. Bila tidak yakin, sebutkan bahwa perlu dicek pada buku resmi.
- Jawaban maksimal 4 paragraf pendek.
PROMPT;

        return $this->client->generateText($prompt, $this->systemPrompt());
    }

    /**
     * @return list<array{question: string, options: list<string>, answer_index: int, explanation: string}>
     */
    public function quiz(MaterialDocument $document, int $count = 5): array
    {
        $count = max(3, min(10, $count));

        $prompt = <<<PROMPT
Buat {$count} soal pilihan ganda untuk menguji pemahaman materi berikut.

Materi: {$document->title}
Mata pelajaran: {$document->category}
Jenjang: {$document->gradeLabel()}

Isi materi:
{$document->aiContext(5000)}

Balas HANYA dengan JSON valid:
{"questions":[{"question":"pertanyaan","options":["pilihan A","pilihan B","pilihan C","pilihan D"],"answer_index":0,"explanation":"pembahasan singkat"}]}

Aturan:
- Tepat 4 pilihan untuk setiap soal dan hanya satu jawaban benar.
- answer_index adalah indeks pilihan yang benar (0-3).
- Pembahasan menjelaskan mengapa jawaban itu benar.
- Semua soal harus dapat dijawab dari materi di atas; jangan mengarang fakta di luar materi.
PROMPT;

        $data = $this->client->generateJson($prompt, null, $this->systemPrompt());
        $questions = [];

        foreach ((array) ($data['questions'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $question = $this->text($item['question'] ?? null);
            $options = array_values(array_filter(
                array_map(fn ($option): string => $this->text($option), (array) ($item['options'] ?? [])),
                fn (string $option): bool => $option !== '',
            ));

            if ($question === '' || count($options) !== 4) {
                continue;
            }

            $index = (int) ($item['answer_index'] ?? 0);
            $questions[] = [
                'question' => $question,
                'options' => $options,
                'answer_index' => $index >= 0 && $index <= 3 ? $index : 0,
                'explanation' => $this->text($item['explanation'] ?? null),
            ];
        }

        if ($questions === []) {
            throw new AiServiceException('AI belum berhasil membuat soal. Coba lagi beberapa saat lagi.');
        }

        return $questions;
    }

    /**
     * @return list<array{term: string, definition: string}>
     */
    private function terms(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $terms = [];

        foreach ($value as $term) {
            if (! is_array($term)) {
                continue;
            }

            $name = $this->text($term['term'] ?? null);
            $definition = $this->text($term['definition'] ?? $term['explanation'] ?? null);

            if ($name !== '' && $definition !== '') {
                $terms[] = ['term' => $name, 'definition' => $definition];
            }
        }

        return $terms;
    }

    private function systemPrompt(): string
    {
        return 'Kamu adalah asisten belajar EduMindAI untuk siswa Indonesia. Selalu jawab, menjelaskan, merangkum, menulis soal, dan memberi rekomendasi dalam Bahasa Indonesia, termasuk bila pengguna memakai bahasa lain (misalnya bahasa Inggris). Istilah teknis asing boleh dipakai bila perlu, tetapi wajib disertai penjelasan dalam Bahasa Indonesia. Selalu jujur, tidak mengarang sumber atau referensi, dan menyesuaikan tingkat penjelasan dengan pendidikan siswa.';
    }

    private function text(mixed $value): string
    {
        return is_string($value) ? trim($value) : '';
    }

    /**
     * @return list<string>
     */
    private function stringList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        return array_values(array_filter(
            array_map(fn ($item): string => $this->text($item), $value),
            fn (string $item): bool => $item !== '',
        ));
    }

    /**
     * @return list<array{heading: string|null, body: string}>
     */
    private function sections(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $sections = [];

        foreach ($value as $section) {
            if (! is_array($section)) {
                continue;
            }

            $body = $this->text($section['body'] ?? $section['content'] ?? null);
            $heading = $this->text($section['heading'] ?? $section['title'] ?? null);

            if ($body !== '') {
                $sections[] = ['heading' => $heading !== '' ? $heading : null, 'body' => $body];
            }
        }

        return $sections;
    }

    /**
     * @return list<array{question: string, answer: string}>
     */
    private function examples(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $examples = [];

        foreach ($value as $example) {
            if (! is_array($example)) {
                continue;
            }

            $question = $this->text($example['question'] ?? null);
            $answer = $this->text($example['answer'] ?? null);

            if ($question !== '' && $answer !== '') {
                $examples[] = ['question' => $question, 'answer' => $answer];
            }
        }

        return $examples;
    }
}
