<?php

namespace Database\Factories;

use App\Models\EvaluationReport;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EvaluationReport>
 */
class EvaluationReportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => 'Sentiment Evaluation',
            'target_label' => 'Negative',
            'total_items' => 4,
            'correct_items' => 3,
            'accuracy' => 0.75,
            'precision' => 0.5,
            'recall' => 1.0,
            'f1_score' => 0.6667,
            'true_positives' => 1,
            'false_positives' => 1,
            'true_negatives' => 2,
            'false_negatives' => 0,
            'result_json' => [
                'metrics' => [],
                'nlp_result' => [],
            ],
        ];
    }
}
