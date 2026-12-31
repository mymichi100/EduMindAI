<?php

namespace App\Services;

use App\Models\LearningMaterial;
use App\Models\User;
use App\Support\MaterialDocument;

/**
 * Mengubah pasangan (tipe, id/slug) dari URL menjadi MaterialDocument sekaligus
 * menegakkan aturan akses: materi resmi harus terbit, materi AI hanya pemiliknya.
 */
class MaterialResolver
{
    public function resolve(User $user, string $type, string $material): MaterialDocument
    {
        if ($type === 'materi') {
            $found = LearningMaterial::query()
                ->with(['subject', 'materialCategory'])
                ->where('status', LearningMaterial::STATUS_PUBLISHED)
                ->where(function ($query) use ($material): void {
                    $query->where('slug', $material);

                    if (ctype_digit($material)) {
                        $query->orWhere('id', (int) $material);
                    }
                })
                ->first();

            abort_if($found === null, 404);

            return MaterialDocument::fromOfficial($found);
        }

        abort_unless($type === 'ai', 404);

        $found = $user->studyMaterials()->with('category')->findOrFail($material);

        return MaterialDocument::fromStudy($found);
    }
}
