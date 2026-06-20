<?php

namespace App\Services;

use Illuminate\Support\Str;

class SentimentLabelNormalizer
{
    /**
     * @var array<string, string>
     */
    private const LABELS = [
        'pos' => 'Positive',
        'positive' => 'Positive',
        'neg' => 'Negative',
        'negative' => 'Negative',
        'neu' => 'Neutral',
        'neutral' => 'Neutral',
        'mix' => 'Mixed',
        'mixed' => 'Mixed',
    ];

    public function normalize(mixed $label): ?string
    {
        $key = Str::of((string) $label)->trim()->lower()->replace([' ', '-', '_'], '')->toString();

        return self::LABELS[$key] ?? null;
    }

    /**
     * @return array<int, string>
     */
    public function allowedLabels(): array
    {
        return ['Positive', 'Negative', 'Neutral', 'Mixed'];
    }
}
