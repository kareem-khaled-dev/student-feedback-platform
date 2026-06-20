<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SplFileObject;

class EvaluationDatasetCsvReader
{
    /**
     * @var array<int, string>
     */
    private const LABEL_COLUMNS = ['sentiment', 'expected_sentiment', 'true_sentiment', 'label', 'classification'];

    public function __construct(private SentimentLabelNormalizer $labels) {}

    /**
     * @return array<int, array{source_id: int|null, feedback: string, expected_label: string}>
     */
    public function read(UploadedFile $file): array
    {
        $csv = new SplFileObject($file->getRealPath());
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY);

        $headers = $this->readHeaders($csv);
        $feedbackIndex = array_search('feedback', $headers, true);
        $labelIndex = $this->labelIndex($headers);
        $idIndex = array_search('id', $headers, true);

        if ($feedbackIndex === false) {
            throw ValidationException::withMessages([
                'dataset_file' => 'The CSV file must contain a feedback column.',
            ]);
        }

        if ($labelIndex === null) {
            throw ValidationException::withMessages([
                'dataset_file' => 'The CSV file must contain a sentiment label column. Supported names: sentiment, expected_sentiment, true_sentiment, label, classification.',
            ]);
        }

        $items = [];

        foreach ($csv as $rowIndex => $row) {
            if ($rowIndex === 0) {
                continue;
            }

            if (! is_array($row) || $row === [null]) {
                continue;
            }

            $feedback = trim((string) ($row[$feedbackIndex] ?? ''));
            $expectedLabel = $this->labels->normalize($row[$labelIndex] ?? null);

            if ($feedback === '' && $expectedLabel === null) {
                continue;
            }

            if ($feedback === '' || $expectedLabel === null) {
                throw ValidationException::withMessages([
                    'dataset_file' => 'Every non-empty evaluation row must include feedback and a valid sentiment label.',
                ]);
            }

            $items[] = [
                'source_id' => $this->sourceId($row, $idIndex, count($items) + 1),
                'feedback' => $feedback,
                'expected_label' => $expectedLabel,
            ];
        }

        if ($items === []) {
            throw ValidationException::withMessages([
                'dataset_file' => 'The CSV file does not contain any evaluation rows.',
            ]);
        }

        return $items;
    }

    /**
     * @return array<int, string>
     */
    private function readHeaders(SplFileObject $csv): array
    {
        $row = $csv->fgetcsv();

        if (! is_array($row) || $row === [null]) {
            throw ValidationException::withMessages([
                'dataset_file' => 'The CSV file is empty.',
            ]);
        }

        return collect($row)
            ->map(fn (mixed $header): string => Str::of((string) $header)->trim()->lower()->toString())
            ->all();
    }

    /**
     * @param  array<int, string>  $headers
     */
    private function labelIndex(array $headers): ?int
    {
        foreach (self::LABEL_COLUMNS as $column) {
            $index = array_search($column, $headers, true);

            if ($index !== false) {
                return $index;
            }
        }

        return null;
    }

    /**
     * @param  array<int, mixed>  $row
     */
    private function sourceId(array $row, int|false $idIndex, int $fallback): int
    {
        if ($idIndex === false) {
            return $fallback;
        }

        $sourceId = filter_var($row[$idIndex] ?? null, FILTER_VALIDATE_INT);

        return is_int($sourceId) ? $sourceId : $fallback;
    }
}
