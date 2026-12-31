<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Support\UploadDisk;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'library_chapter_id',
    'title',
    'slug',
    'description',
    'content',
    'image_path',
    'sort_order',
    'is_published',
    'source_key',
    'content_version',
    'synced_at',
    'is_customized',
])]
class LibraryMaterial extends Model
{
    /**
     * @return BelongsTo<LibraryChapter, $this>
     */
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(LibraryChapter::class, 'library_chapter_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? UploadDisk::disk()->url($this->image_path) : null;
    }

    public function introduction(): string
    {
        return trim((string) $this->contentValue('introduction', ''));
    }

    public function summaryText(): string
    {
        return trim((string) $this->contentValue('summary', ''));
    }

    /**
     * @return list<string>
     */
    public function objectives(): array
    {
        return $this->stringList('objectives');
    }

    /**
     * @return list<string>
     */
    public function competencies(): array
    {
        return $this->stringList('competencies');
    }

    /**
     * @return list<string>
     */
    public function applications(): array
    {
        return $this->stringList('applications');
    }

    /**
     * @return list<string>
     */
    public function commonMistakes(): array
    {
        return $this->stringList('common_mistakes');
    }

    /**
     * @return list<string>
     */
    public function referencesList(): array
    {
        return $this->stringList('references');
    }

    /**
     * @return list<array{heading: string, body: string}>
     */
    public function theory(): array
    {
        $sections = [];

        foreach ((array) $this->contentValue('theory', []) as $section) {
            if (! is_array($section)) {
                continue;
            }

            $body = trim((string) ($section['body'] ?? ''));
            $heading = trim((string) ($section['heading'] ?? ''));

            if ($body !== '') {
                $sections[] = ['heading' => $heading !== '' ? $heading : 'Pembahasan', 'body' => $body];
            }
        }

        return $sections;
    }

    /**
     * @return list<array{term: string, definition: string}>
     */
    public function keyTerms(): array
    {
        $terms = [];

        foreach ((array) $this->contentValue('key_terms', []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $term = trim((string) ($item['term'] ?? ''));
            $definition = trim((string) ($item['definition'] ?? ''));

            if ($term !== '' && $definition !== '') {
                $terms[] = ['term' => $term, 'definition' => $definition];
            }
        }

        return $terms;
    }

    /**
     * @return list<array{question: string, answer: string}>
     */
    public function examples(): array
    {
        $examples = [];

        foreach ((array) $this->contentValue('examples', []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $question = trim((string) ($item['question'] ?? ''));
            $answer = trim((string) ($item['answer'] ?? ''));

            if ($question !== '' && $answer !== '') {
                $examples[] = ['question' => $question, 'answer' => $answer];
            }
        }

        return $examples;
    }

    /**
     * Teks lengkap materi untuk konteks AI dan pencarian.
     */
    public function plainText(): string
    {
        $parts = [
            $this->title,
            (string) $this->description,
            $this->introduction(),
        ];

        foreach ($this->objectives() as $objective) {
            $parts[] = 'Tujuan: '.$objective;
        }

        foreach ($this->competencies() as $competency) {
            $parts[] = 'Kompetensi: '.$competency;
        }

        foreach ($this->theory() as $section) {
            $parts[] = $section['heading']."\n".$section['body'];
        }

        foreach ($this->keyTerms() as $term) {
            $parts[] = 'Istilah '.$term['term'].': '.$term['definition'];
        }

        foreach ($this->applications() as $application) {
            $parts[] = 'Penerapan: '.$application;
        }

        foreach ($this->examples() as $example) {
            $parts[] = 'Contoh soal: '.$example['question']."\nPembahasan: ".$example['answer'];
        }

        foreach ($this->commonMistakes() as $mistake) {
            $parts[] = 'Kesalahan umum: '.$mistake;
        }

        if ($this->summaryText() !== '') {
            $parts[] = 'Rangkuman: '.$this->summaryText();
        }

        foreach ($this->referencesList() as $reference) {
            $parts[] = 'Referensi: '.$reference;
        }

        return trim(implode("\n\n", array_filter($parts)));
    }

    public function content(): array
    {
        return is_array($this->content) ? $this->content : [];
    }

    private function contentValue(string $key, mixed $default = []): mixed
    {
        $content = $this->content();

        return $content[$key] ?? $default;
    }

    /**
     * @return list<string>
     */
    private function stringList(string $key): array
    {
        $items = [];

        foreach ((array) $this->contentValue($key, []) as $item) {
            if (is_string($item) && trim($item) !== '') {
                $items[] = trim($item);
            }
        }

        return $items;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'is_published' => 'boolean',
            'is_customized' => 'boolean',
            'sort_order' => 'integer',
            'content_version' => 'integer',
            'synced_at' => 'datetime',
        ];
    }
}
