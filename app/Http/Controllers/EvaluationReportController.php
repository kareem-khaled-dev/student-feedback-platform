<?php

namespace App\Http\Controllers;

use App\Actions\CreateEvaluationReport;
use App\Http\Requests\StoreEvaluationReportRequest;
use App\Models\EvaluationItem;
use App\Models\EvaluationReport;
use App\Services\EvaluationDatasetCsvReader;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EvaluationReportController extends Controller
{
    public function index(Request $request): View
    {
        return view('evaluation-reports.index', [
            'reports' => EvaluationReport::query()
                ->whereBelongsTo($request->user())
                ->latest()
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('evaluation-reports.create');
    }

    public function store(StoreEvaluationReportRequest $request, EvaluationDatasetCsvReader $csvReader, CreateEvaluationReport $createReport): RedirectResponse
    {
        $validated = $request->validated();
        $dataset = $this->limitDataset($csvReader->read($request->file('dataset_file')));

        try {
            $report = $createReport->execute($request->user(), $validated['title'], $dataset);
        } catch (ConnectionException|RequestException) {
            return back()
                ->withInput()
                ->withErrors(['dataset_file' => 'The FastAPI NLP service is unavailable. Start the service and try again.']);
        }

        return redirect()->route('evaluation-reports.show', $report);
    }

    public function show(Request $request, EvaluationReport $evaluationReport): View
    {
        $this->authorizeReport($request, $evaluationReport);

        $items = $evaluationReport->items()
            ->when($request->filled('expected'), function ($query) use ($request): void {
                $query->where('expected_label', $request->string('expected')->title()->toString());
            })
            ->when($request->filled('predicted'), function ($query) use ($request): void {
                $query->where('predicted_label', $request->string('predicted')->title()->toString());
            })
            ->when($request->filled('result'), function ($query) use ($request): void {
                $query->where('is_correct', $request->input('result') === 'correct');
            })
            ->orderBy('source_id')
            ->paginate(15)
            ->withQueryString();

        return view('evaluation-reports.show', [
            'report' => $evaluationReport,
            'items' => $items,
            'labels' => ['Positive', 'Negative', 'Neutral', 'Mixed'],
        ]);
    }

    public function exportCsv(Request $request, EvaluationReport $evaluationReport): StreamedResponse
    {
        $this->authorizeReport($request, $evaluationReport);

        return response()->streamDownload(function () use ($evaluationReport): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['Feedback', 'Expected Label', 'Predicted Label', 'Score', 'Correct']);

            $evaluationReport->items()->orderBy('source_id')->cursor()->each(function (EvaluationItem $item) use ($output): void {
                fputcsv($output, [
                    $item->feedback,
                    $item->expected_label,
                    $item->predicted_label,
                    $item->predicted_score,
                    $item->is_correct ? 'yes' : 'no',
                ]);
            });

            fclose($output);
        }, Str::slug($evaluationReport->title).'-evaluation.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function destroy(Request $request, EvaluationReport $evaluationReport): RedirectResponse
    {
        $this->authorizeReport($request, $evaluationReport);

        $evaluationReport->delete();

        return redirect()->route('evaluation-reports.index');
    }

    private function authorizeReport(Request $request, EvaluationReport $report): void
    {
        abort_unless($report->user_id === $request->user()->id, 403);
    }

    /**
     * @param  array<int, array{source_id: int|null, feedback: string, expected_label: string}>  $dataset
     * @return array<int, array{source_id: int|null, feedback: string, expected_label: string}>
     */
    private function limitDataset(array $dataset): array
    {
        if (count($dataset) > 500) {
            throw ValidationException::withMessages([
                'dataset_file' => 'A single evaluation can contain at most 500 feedback rows.',
            ]);
        }

        return $dataset;
    }
}
