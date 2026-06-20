<?php

namespace App\Services;

class ClassificationMetricsCalculator
{
    /**
     * @param  array<int, array{expected_label: string, predicted_label: string|null}>  $items
     * @return array{target_label: string, total_items: int, correct_items: int, accuracy: float, precision: float, recall: float, f1_score: float, true_positives: int, false_positives: int, true_negatives: int, false_negatives: int}
     */
    public function calculate(array $items, string $targetLabel = 'Negative'): array
    {
        $total = count($items);
        $correct = 0;
        $truePositives = 0;
        $falsePositives = 0;
        $trueNegatives = 0;
        $falseNegatives = 0;

        foreach ($items as $item) {
            $expectedIsTarget = $item['expected_label'] === $targetLabel;
            $predictedIsTarget = $item['predicted_label'] === $targetLabel;

            if ($item['expected_label'] === $item['predicted_label']) {
                $correct++;
            }

            if ($expectedIsTarget && $predictedIsTarget) {
                $truePositives++;
            } elseif (! $expectedIsTarget && $predictedIsTarget) {
                $falsePositives++;
            } elseif ($expectedIsTarget) {
                $falseNegatives++;
            } else {
                $trueNegatives++;
            }
        }

        $precision = $this->divide($truePositives, $truePositives + $falsePositives);
        $recall = $this->divide($truePositives, $truePositives + $falseNegatives);

        return [
            'target_label' => $targetLabel,
            'total_items' => $total,
            'correct_items' => $correct,
            'accuracy' => $this->divide($correct, $total),
            'precision' => $precision,
            'recall' => $recall,
            'f1_score' => $this->divide(2 * $precision * $recall, $precision + $recall),
            'true_positives' => $truePositives,
            'false_positives' => $falsePositives,
            'true_negatives' => $trueNegatives,
            'false_negatives' => $falseNegatives,
        ];
    }

    private function divide(float|int $numerator, float|int $denominator): float
    {
        if ((float) $denominator === 0.0) {
            return 0.0;
        }

        return round($numerator / $denominator, 4);
    }
}
