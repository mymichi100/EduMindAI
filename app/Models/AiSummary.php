<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'title',
    'subject',
    'summary_length',
    'source_type',
    'source_text',
    'source_file_name',
    'source_file_size',
    'summary',
    'key_points',
    'concepts',
    'terms',
    'conclusion',
    'model',
])]
class AiSummary extends Model
{
    public const LENGTH_SHORT = 'singkat';

    public const LENGTH_MEDIUM = 'sedang';

    public const LENGTH_FULL = 'lengkap';

    /**
     * @var array<string, string>
     */
    public const LENGTHS = [
        self::LENGTH_SHORT => 'Singkat',
        self::LENGTH_MEDIUM => 'Sedang',
        self::LENGTH_FULL => 'Lengkap',
    ];

    public const SOURCE_TEXT = 'teks';

    public const SOURCE_FILE = 'file';

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lengthLabel(): string
    {
        return __(self::LENGTHS[$this->summary_length] ?? ucfirst((string) $this->summary_length));
    }

    /**
     * Teks hasil rangkuman yang siap disalin atau diunduh.
     */
    public function toPlainText(): string
    {
        $lines = [$this->title, $this->subject.' · Rangkuman '.$this->lengthLabel(), ''];

        $lines[] = 'RINGKASAN UMUM';
        $lines[] = (string) $this->summary;
        $lines[] = '';

        $lines[] = 'POIN-POIN PENTING';
        foreach ((array) $this->key_points as $index => $point) {
            $lines[] = ($index + 1).'. '.$point;
        }
        $lines[] = '';

        $lines[] = 'PENJELASAN KONSEP UTAMA';
        foreach ((array) $this->concepts as $concept) {
            $lines[] = ($concept['title'] ?? 'Konsep').': '.($concept['explanation'] ?? '');
            $lines[] = '';
        }

        $lines[] = 'ISTILAH PENTING';
        foreach ((array) $this->terms as $term) {
            $lines[] = '- '.($term['term'] ?? '').': '.($term['definition'] ?? '');
        }
        $lines[] = '';

        $lines[] = 'KESIMPULAN';
        $lines[] = (string) $this->conclusion;

        return trim(implode("\n", $lines));
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'key_points' => 'array',
            'concepts' => 'array',
            'terms' => 'array',
            'source_file_size' => 'integer',
        ];
    }
}
