<?php

namespace App\Models;

use Database\Factories\AnalysisItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $analysis_id
 * @property int|null $source_id
 * @property string $original_text
 * @property string|null $cleaned_text
 * @property string|null $sentiment
 * @property float|null $sentiment_score
 * @property array<int, string>|null $tokens
 * @property array<int, string>|null $filtered_tokens
 * @property array<int, string>|null $lemmas
 * @property array<int, string>|null $keywords
 * @property array<int, string>|null $topics
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['analysis_id', 'source_id', 'original_text', 'cleaned_text', 'sentiment', 'sentiment_score', 'tokens', 'filtered_tokens', 'lemmas', 'keywords', 'topics'])]
class AnalysisItem extends Model
{
    /** @use HasFactory<AnalysisItemFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Analysis, $this>
     */
    public function analysis(): BelongsTo
    {
        return $this->belongsTo(Analysis::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source_id' => 'integer',
            'sentiment_score' => 'float',
            'tokens' => 'array',
            'filtered_tokens' => 'array',
            'lemmas' => 'array',
            'keywords' => 'array',
            'topics' => 'array',
        ];
    }
}
