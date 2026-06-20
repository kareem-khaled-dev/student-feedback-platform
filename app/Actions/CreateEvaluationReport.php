<?php

namespace App\Actions;

use App\Models\EvaluationReport;
use App\Models\User;
use App\Services\ClassificationMetricsCalculator;
use App\Services\NlpServiceClient;
use App\Services\SentimentLabelNormalizer;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class CreateEvaluationReport
{
    public function __construct(
        private NlpServiceClient $client,
        private ClassificationMetricsCalculator $metrics,
        private SentimentLabelNormalizer $labels,
    ) {}

    /**
     * @param  array<int, array{source_id: int|null, feedback: string, expected_label: string}>  $dataset
     */
    public function execute(User $user, string $title, array $dataset): EvaluationReport
    {
        $requestItems = collect($dataset)
            ->values()
            ->map(fn (array $item, int $index): array => [
                'id' => $item['source_id'] ?? $index + 1,
                'feedback' => $item['feedback'],
            ])
            ->all();

        $result = $this->client->analyzeBatch($requestItems);
        $evaluatedItems = $this->evaluatedItems($dataset, Arr::get($result, 'items', []));
        $metrics = $this->metrics->calculate($evaluatedItems, 'Negative');

        return DB::transaction(function () use ($user, $title, $result, $evaluatedItems, $metrics): EvaluationReport {
            $report = EvaluationReport::create([
                'user_id' => $user->id,
                'title' => $title,
                ...$metrics,
                'result_json' => [
                    'metrics' => $metrics,
                    'nlp_result' => $result,
                ],
            ]);

            foreach ($evaluatedItems as $item) {
                $report->items()->create([
                    'source_id' => $item['source_id'],
                    'feedback' => $item['feedback'],
                    'expected_label' => $item['expected_label'],
                    'predicted_label' => $item['predicted_label'],
                    'predicted_score' => $item['predicted_score'],
                    'is_correct' => $item['expected_label'] === $item['predicted_label'],
                    'analysis_payload' => $item['analysis_payload'],
                ]);
            }

            return $report;
        });
    }

    /**
     * @param  array<int, array{source_id: int|null, feedback: string, expected_label: string}>  $dataset
     * @param  array<int, array<string, mixed>>  $analysisItems
     * @return array<int, array{source_id: int|null, feedback: string, expected_label: string, predicted_label: string|null, predicted_score: float|null, analysis_payload: array<string, mixed>|null}>
     */
    private function evaluatedItems(array $dataset, array $analysisItems): array
    {
        $analysisById = collect($analysisItems)
            ->keyBy(fn (array $item): string => (string) Arr::get($item, 'id'))
            ->all();

        return collect($dataset)
            ->values()
            ->map(function (array $datasetItem, int $index) use ($analysisById): array {
                $sourceId = $datasetItem['source_id'] ?? $index + 1;
                $analysisItem = $analysisById[(string) $sourceId] ?? $analysisById[(string) ($index + 1)] ?? null;

                return [
                    'source_id' => $sourceId,
                    'feedback' => $datasetItem['feedback'],
                    'expected_label' => $datasetItem['expected_label'],
                    'predicted_label' => $this->labels->normalize(Arr::get($analysisItem, 'sentiment.label')),
                    'predicted_score' => Arr::get($analysisItem, 'sentiment.score'),
                    'analysis_payload' => $analysisItem,
                ];
            })
            ->all();
    }
}
