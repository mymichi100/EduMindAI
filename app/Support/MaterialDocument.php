<?php

namespace App\Support;

use App\Models\LearningMaterial;
use App\Models\StudyMaterial;

/**
 * Bentuk seragam materi resmi (admin) dan materi hasil AI agar halaman daftar,
 * detail, AI Tutor, rangkuman, dan kuis memakai satu jalur logika.
 */
final class MaterialDocument
{
    /**
     * @param  list<string>  $objectives
     * @param  list<array{heading: string|null, body: string}>  $sections
     * @param  list<array{question: string, answer: string}>  $examples
     * @param  list<string>  $applications
     * @param  list<string>  $keyPoints
     */
    public function __construct(
        public readonly string $type,
        public readonly int $id,
        public readonly string $title,
        public readonly ?string $category,
        public readonly ?string $gradeLevel,
        public readonly ?string $classLevel,
        public readonly ?string $description,
        public readonly array $objectives,
        public readonly array $sections,
        public readonly array $examples,
        public readonly array $applications,
        public readonly array $keyPoints,
        public readonly ?string $conclusion,
        public readonly string $plainContent,
        public readonly bool $isAi,
    ) {}

    public static function fromOfficial(LearningMaterial $material): self
    {
        $content = trim((string) $material->content);
        $description = trim((string) $material->description);

        return new self(
            type: 'materi',
            id: $material->id,
            title: $material->title,
            category: $material->materialCategory?->name ?: ($material->category ?: $material->subject?->name),
            gradeLevel: LearningMaterial::GRADE_LEVELS[$material->grade_level] ?? null,
            classLevel: null,
            description: $description !== '' ? $description : null,
            objectives: [],
            sections: $content !== '' ? [['heading' => null, 'body' => $content]] : [],
            examples: [],
            applications: [],
            keyPoints: [],
            conclusion: null,
            plainContent: trim(implode("\n\n", array_filter([$material->title, $description, $content]))),
            isAi: false,
        );
    }

    public static function fromStudy(StudyMaterial $material): self
    {
        $content = is_array($material->content) ? $material->content : [];
        $sections = [];

        foreach ((array) ($content['sections'] ?? []) as $section) {
            if (! is_array($section)) {
                continue;
            }

            $body = trim((string) ($section['body'] ?? ''));
            $heading = trim((string) ($section['heading'] ?? ''));

            if ($body !== '') {
                $sections[] = ['heading' => $heading !== '' ? $heading : null, 'body' => $body];
            }
        }

        $examples = [];

        foreach ((array) ($content['examples'] ?? []) as $example) {
            if (! is_array($example)) {
                continue;
            }

            $question = trim((string) ($example['question'] ?? ''));
            $answer = trim((string) ($example['answer'] ?? ''));

            if ($question !== '' && $answer !== '') {
                $examples[] = ['question' => $question, 'answer' => $answer];
            }
        }

        $plainContent = trim(implode("\n\n", array_filter([
            $material->title,
            $material->description,
            ...array_map(fn (array $section): string => trim(($section['heading'] ?? '')."\n".$section['body']), $sections),
            $content['conclusion'] ?? null,
        ])));

        return new self(
            type: 'ai',
            id: $material->id,
            title: $material->title,
            category: $material->category?->name ?? 'Materi AI',
            gradeLevel: LearningMaterial::GRADE_LEVELS[$material->grade_level] ?? null,
            classLevel: $material->class_level,
            description: $material->description,
            objectives: self::stringList($content['objectives'] ?? []),
            sections: $sections,
            examples: $examples,
            applications: self::stringList($content['applications'] ?? []),
            keyPoints: self::stringList($content['key_points'] ?? []),
            conclusion: filled($content['conclusion'] ?? null) ? trim((string) $content['conclusion']) : null,
            plainContent: $plainContent,
            isAi: true,
        );
    }

    /**
     * Potongan konteks untuk prompt AI (dibatasi agar hemat token).
     */
    public function aiContext(int $limit = 7000): string
    {
        $text = $this->plainContent;

        if ($this->objectives !== []) {
            $text = "Tujuan pembelajaran:\n- ".implode("\n- ", $this->objectives)."\n\n".$text;
        }

        if ($this->keyPoints !== []) {
            $text .= "\n\nPoin penting:\n- ".implode("\n- ", $this->keyPoints);
        }

        return mb_substr($text, 0, $limit);
    }

    public function url(): string
    {
        return route('materials.show', [$this->type, $this->id]);
    }

    public function gradeLabel(): string
    {
        $parts = array_filter([$this->gradeLevel, $this->classLevel]);

        return $parts === [] ? 'Semua jenjang' : implode(' · ', $parts);
    }

    /**
     * @return list<string>
     */
    private static function stringList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        $items = [];

        foreach ($value as $item) {
            if (is_string($item) && trim($item) !== '') {
                $items[] = trim($item);
            }
        }

        return $items;
    }
}
