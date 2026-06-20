<?php

namespace App\Models;

use Database\Factories\EvaluationItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property int $evaluation_report_id
 * @property int|null $source_id
 * @property string $feedback
 * @property string $expected_label
 * @property string|null $predicted_label
 * @property float|null $predicted_score
 * @property bool $is_correct
 * @property array<string, mixed>|null $analysis_payload
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['evaluation_report_id', 'source_id', 'feedback', 'expected_label', 'predicted_label', 'predicted_score', 'is_correct', 'analysis_payload'])]
class EvaluationItem extends Model
{
    /** @use HasFactory<EvaluationItemFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<EvaluationReport, $this>
     */
    public function report(): BelongsTo
    {
        return $this->belongsTo(EvaluationReport::class, 'evaluation_report_id');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'source_id' => 'integer',
            'predicted_score' => 'float',
            'is_correct' => 'boolean',
            'analysis_payload' => 'array',
        ];
    }
}
