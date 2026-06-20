<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use SplFileObject;

class FeedbackCsvReader
{
    /**
     * @return array<int, string>
     */
    public function read(UploadedFile $file): array
    {
        $csv = new SplFileObject($file->getRealPath());
        $csv->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY);

        $headers = $this->readHeaders($csv);
        $feedbackIndex = array_search('feedback', $headers, true);

        if ($feedbackIndex === false) {
            throw ValidationException::withMessages([
                'csv_file' => 'The CSV file must contain a feedback column.',
            ]);
        }

        $comments = [];

        foreach ($csv as $rowIndex => $row) {
            if ($rowIndex === 0) {
                continue;
            }

            if (! is_array($row) || $row === [null]) {
                continue;
            }

            $feedback = trim((string) ($row[$feedbackIndex] ?? ''));

            if ($feedback !== '') {
                $comments[] = $feedback;
            }
        }

        if ($comments === []) {
            throw ValidationException::withMessages([
                'csv_file' => 'The CSV file does not contain any feedback comments.',
            ]);
        }

        return $comments;
    }

    /**
     * @return array<int, string>
     */
    private function readHeaders(SplFileObject $csv): array
    {
        $row = $csv->fgetcsv();

        if (! is_array($row) || $row === [null]) {
            throw ValidationException::withMessages([
                'csv_file' => 'The CSV file is empty.',
            ]);
        }

        return collect($row)
            ->map(fn (mixed $header): string => Str::of((string) $header)->trim()->lower()->toString())
            ->all();
    }
}
