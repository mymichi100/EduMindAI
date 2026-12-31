<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'library_chapter_id',
    'type',
    'question',
    'options',
    'correct_answer',
    'explanation',
    'sort_order',
])]
class LibraryQuestion extends Model
{
    public const TYPE_MULTIPLE_CHOICE = 'pilihan_ganda';

    public const TYPE_TRUE_FALSE = 'benar_salah';

    public const TYPE_SHORT_ANSWER = 'isian_singkat';

    public const TYPE_ESSAY = 'uraian';

    public const TYPE_CASE_STUDY = 'studi_kasus';

    public const TYPE_APPLICATION = 'penerapan';

    /**
     * @var array<string, string>
     */
    public const TYPES = [
        self::TYPE_MULTIPLE_CHOICE => 'Pilihan ganda',
        self::TYPE_TRUE_FALSE => 'Benar atau salah',
        self::TYPE_SHORT_ANSWER => 'Isian singkat',
        self::TYPE_ESSAY => 'Uraian',
        self::TYPE_CASE_STUDY => 'Studi kasus',
        self::TYPE_APPLICATION => 'Penerapan konsep',
    ];

    /**
     * Jenis jawaban terbuka yang dinilai dengan membandingkan jawaban siswa
     * pada contoh jawaban, bukan dicocokkan persis.
     *
     * @var list<string>
     */
    public const OPEN_TYPES = [
        self::TYPE_ESSAY,
        self::TYPE_CASE_STUDY,
        self::TYPE_APPLICATION,
    ];

    /**
     * @return BelongsTo<LibraryChapter, $this>
     */
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(LibraryChapter::class, 'library_chapter_id');
    }

    public function typeLabel(): string
    {
        return __(self::TYPES[$this->type] ?? ucfirst((string) $this->type));
    }

    public function isOpenAnswer(): bool
    {
        return in_array($this->type, self::OPEN_TYPES, true);
    }

    /**
     * @return list<string>
     */
    public function optionsList(): array
    {
        return array_values(array_filter(
            array_map(fn ($option): string => trim((string) $option), (array) ($this->options ?? [])),
            fn (string $option): bool => $option !== '',
        ));
    }

    /**
     * Kunci jawaban untuk pilihan ganda (indeks 0-3).
     */
    public function correctIndex(): ?int
    {
        if ($this->type !== self::TYPE_MULTIPLE_CHOICE) {
            return null;
        }

        $index = (int) $this->correct_answer;

        return $index >= 0 && $index <= 3 ? $index : null;
    }

    /**
     * Alternatif jawaban untuk isian singkat.
     *
     * @return list<string>
     */
    public function shortAnswerOptions(): array
    {
        return array_values(array_filter(
            array_map(fn (string $item): string => trim($item), explode('|', (string) $this->correct_answer)),
            fn (string $item): bool => $item !== '',
        ));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'options' => 'array',
            'sort_order' => 'integer',
        ];
    }
}
