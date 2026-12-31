<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['channel', 'query', 'matched_entry_ids', 'top_score', 'answered', 'escalated'])]
class AiKnowledgeSearch extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'matched_entry_ids' => 'array',
            'answered' => 'boolean',
            'escalated' => 'boolean',
        ];
    }
}
