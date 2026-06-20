<?php

namespace App\Models;

use Database\Factories\EvaluationReportFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $target_label
 * @property int $total_items
 * @property int $correct_items
 * @property float $accuracy
 * @property float $precision
 * @property float $recall
 * @property float $f1_score
 * @property int $true_positives
 * @property int $false_positives
 * @property int $true_negatives
 * @property int $false_negatives
 * @property array<string, mixed> $result_json
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['user_id', 'title', 'target_label', 'total_items', 'correct_items', 'accuracy', 'precision', 'recall', 'f1_score', 'true_positives', 'false_positives', 'true_negatives', 'false_negatives', 'result_json'])]
class EvaluationReport extends Model
{
    /** @use HasFactory<EvaluationReportFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany<EvaluationItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(EvaluationItem::class);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'total_items' => 'integer',
            'correct_items' => 'integer',
            'accuracy' => 'float',
            'precision' => 'float',
            'recall' => 'float',
            'f1_score' => 'float',
            'true_positives' => 'integer',
            'false_positives' => 'integer',
            'true_negatives' => 'integer',
            'false_negatives' => 'integer',
            'result_json' => 'array',
        ];
    }
}
