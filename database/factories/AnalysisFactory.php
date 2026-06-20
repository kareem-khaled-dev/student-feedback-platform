<?php

namespace Database\Factories;

use App\Models\Analysis;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Analysis>
 */
class AnalysisFactory extends Factory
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
            'title' => fake()->sentence(3),
            'input_type' => 'text',
            'total_comments' => 1,
            'main_sentiment' => 'Positive',
            'top_topic' => 'Lecture',
            'result_json' => [
                'total_comments' => 1,
                'sentiment_distribution' => [
                    'positive' => 1,
                    'negative' => 0,
                    'neutral' => 0,
                    'mixed' => 0,
                ],
                'top_keywords' => [],
                'topic_distribution' => [],
                'items' => [],
            ],
            'summary' => fake()->sentence(),
        ];
    }
}
