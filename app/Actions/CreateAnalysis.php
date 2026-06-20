<?php

namespace App\Actions;

use App\Models\Analysis;
use App\Models\User;
use App\Services\NlpServiceClient;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CreateAnalysis
{
    public function __construct(private NlpServiceClient $client) {}

    /**
     * @param  array<int, string>  $comments
     */
    public function execute(User $user, string $title, string $inputType, array $comments): Analysis
    {
        $items = collect($comments)
            ->values()
            ->map(fn (string $feedback, int $index): array => [
                'id' => $index + 1,
                'feedback' => $feedback,
            ])
            ->all();

        $result = $this->client->analyzeBatch($items);

        return DB::transaction(function () use ($user, $title, $inputType, $result): Analysis {
            $analysis = Analysis::create([
                'user_id' => $user->id,
                'title' => $title,
                'input_type' => $inputType,
                'total_comments' => (int) Arr::get($result, 'total_comments', count(Arr::get($result, 'items', []))),
                'main_sentiment' => $this->mainSentiment(Arr::get($result, 'sentiment_distribution', [])),
                'top_topic' => Arr::get($result, 'topic_distribution.0.topic'),
                'result_json' => $result,
                'summary' => Arr::get($result, 'summary'),
            ]);

            foreach (Arr::get($result, 'items', []) as $item) {
                $analysis->items()->create([
                    'source_id' => Arr::get($item, 'id'),
                    'original_text' => Arr::get($item, 'original_text', ''),
                    'cleaned_text' => Arr::get($item, 'cleaned_text'),
                    'sentiment' => Arr::get($item, 'sentiment.label'),
                    'sentiment_score' => Arr::get($item, 'sentiment.score'),
                    'tokens' => Arr::get($item, 'tokens'),
                    'filtered_tokens' => Arr::get($item, 'filtered_tokens'),
                    'lemmas' => Arr::get($item, 'lemmas'),
                    'keywords' => Arr::get($item, 'keywords'),
                    'topics' => Arr::get($item, 'topics'),
                ]);
            }

            return $analysis;
        });
    }

    /**
     * @param  array<string, int|float>  $distribution
     */
    private function mainSentiment(array $distribution): ?string
    {
        if ($distribution === []) {
            return null;
        }

        arsort($distribution);

        $sentiment = array_key_first($distribution);

        return is_string($sentiment) ? ucfirst($sentiment) : null;
    }
}
