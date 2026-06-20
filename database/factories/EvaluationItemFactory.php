<?php

namespace Database\Factories;

use App\Models\EvaluationItem;
use App\Models\EvaluationReport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationItem>
 */
class EvaluationItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'evaluation_report_id' => EvaluationReport::factory(),
            'source_id' => 1,
            'feedback' => 'The exam was hard.',
            'expected_label' => 'Negative',
            'predicted_label' => 'Negative',
            'predicted_score' => -0.72,
            'is_correct' => true,
            'analysis_payload' => [
                'sentiment' => [
                    'label' => 'Negative',
                    'score' => -0.72,
                ],
            ],
        ];
    }
}
