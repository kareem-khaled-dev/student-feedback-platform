<?php

namespace Database\Factories;

use App\Models\Analysis;
use App\Models\AnalysisItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnalysisItem>
 */
class AnalysisItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'analysis_id' => Analysis::factory(),
            'source_id' => 1,
            'original_text' => 'The lecture was clear.',
            'cleaned_text' => 'lecture clear',
            'sentiment' => 'Positive',
            'sentiment_score' => 0.7,
            'tokens' => ['lecture', 'clear'],
            'filtered_tokens' => ['lecture', 'clear'],
            'lemmas' => ['lecture', 'clear'],
            'keywords' => ['lecture', 'clear'],
            'topics' => ['Lecture'],
        ];
    }
}
