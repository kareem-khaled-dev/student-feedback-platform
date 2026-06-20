<?php

namespace App\Http\Controllers;

use App\Actions\CreateAnalysis;
use App\Http\Requests\StoreAnalysisRequest;
use App\Models\Analysis;
use App\Models\AnalysisItem;
use App\Services\FeedbackCsvReader;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnalysisController extends Controller
{
    public function index(Request $request): View
    {
        $analyses = Analysis::query()
            ->whereBelongsTo($request->user())
            ->latest()
            ->paginate(10);

        return view('analyses.index', [
            'analyses' => $analyses,
        ]);
    }

    public function create(): View
    {
        return view('analyses.create', [
            'demoFeedback' => implode(PHP_EOL, $this->demoComments()),
        ]);
    }

    public function store(StoreAnalysisRequest $request, FeedbackCsvReader $csvReader, CreateAnalysis $createAnalysis): RedirectResponse
    {
        $validated = $request->validated();
        $comments = $this->commentsFromRequest($request, $csvReader);

        try {
            $analysis = $createAnalysis->execute(
                $request->user(),
                $validated['title'],
                $validated['input_type'],
                $comments,
            );
        } catch (ConnectionException|RequestException) {
            return back()
                ->withInput()
                ->withErrors(['feedback_text' => 'The FastAPI NLP service is unavailable. Start the service and try again.']);
        }

        return redirect()->route('analyses.show', $analysis);
    }

    public function show(Request $request, Analysis $analysis): View
    {
        $this->authorizeAnalysis($request, $analysis);

        $items = $analysis->items()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $query->where('original_text', 'like', '%'.$request->string('search')->toString().'%');
            })
            ->when($request->filled('sentiment'), function ($query) use ($request): void {
                $query->where('sentiment', $request->string('sentiment')->title()->toString());
            })
            ->when($request->filled('topic'), function ($query) use ($request): void {
                $query->where('topics', 'like', '%'.$request->string('topic')->title()->toString().'%');
            })
            ->when($request->input('sort') === 'score', fn ($query) => $query->orderByDesc('sentiment_score'), fn ($query) => $query->orderBy('source_id'))
            ->paginate(10)
            ->withQueryString();

        return view('analyses.show', [
            'analysis' => $analysis,
            'items' => $items,
            'sentiments' => ['Positive', 'Negative', 'Neutral', 'Mixed'],
            'topics' => $this->availableTopics($analysis),
        ]);
    }

    public function exportCsv(Request $request, Analysis $analysis): StreamedResponse
    {
        $this->authorizeAnalysis($request, $analysis);

        return response()->streamDownload(function () use ($analysis): void {
            $output = fopen('php://output', 'w');

            fputcsv($output, ['Original Feedback', 'Cleaned Text', 'Sentiment', 'Score', 'Keywords', 'Topics']);

            $analysis->items()->orderBy('source_id')->cursor()->each(function (AnalysisItem $item) use ($output): void {
                fputcsv($output, [
                    $item->original_text,
                    $item->cleaned_text,
                    $item->sentiment,
                    $item->sentiment_score,
                    implode(', ', $item->keywords ?? []),
                    implode(', ', $item->topics ?? []),
                ]);
            });

            fclose($output);
        }, Str::slug($analysis->title).'-analysis.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }

    public function exportSummary(Request $request, Analysis $analysis): StreamedResponse
    {
        $this->authorizeAnalysis($request, $analysis);

        return response()->streamDownload(function () use ($analysis): void {
            echo $analysis->summary ?? 'No summary was returned by the NLP service.';
        }, Str::slug($analysis->title).'-summary.txt', [
            'Content-Type' => 'text/plain',
        ]);
    }

    public function destroy(Request $request, Analysis $analysis): RedirectResponse
    {
        $this->authorizeAnalysis($request, $analysis);

        $analysis->delete();

        return redirect()->route('analyses.index');
    }

    /**
     * @return array<int, string>
     */
    private function commentsFromRequest(StoreAnalysisRequest $request, FeedbackCsvReader $csvReader): array
    {
        $validated = $request->validated();
        $inputType = $validated['input_type'];

        if ($inputType === 'demo') {
            return $this->demoComments();
        }

        if ($inputType === 'csv') {
            return $this->limitComments($csvReader->read($request->file('csv_file')));
        }

        $comments = Str::of($validated['feedback_text'])
            ->replace(["\r\n", "\r"], "\n")
            ->explode("\n")
            ->map(fn (string $comment): string => trim($comment))
            ->filter()
            ->values()
            ->all();

        if ($comments === []) {
            throw ValidationException::withMessages([
                'feedback_text' => 'Feedback text cannot be empty.',
            ]);
        }

        return $this->limitComments($comments);
    }

    /**
     * @return array<int, string>
     */
    private function demoComments(): array
    {
        return [
            'The doctor explains very clearly and the lectures are useful.',
            'The exam was too hard and the time was not enough.',
            'The slides are organized but the assignments are too many.',
            'The platform videos are helpful, but login is sometimes slow.',
            'The practical examples helped me understand the course.',
        ];
    }

    /**
     * @return array<int, string>
     */
    private function availableTopics(Analysis $analysis): array
    {
        return collect(Arr::get($analysis->result_json, 'topic_distribution', []))
            ->pluck('topic')
            ->filter()
            ->values()
            ->all();
    }

    private function authorizeAnalysis(Request $request, Analysis $analysis): void
    {
        abort_unless($analysis->user_id === $request->user()->id, 403);
    }

    /**
     * @param  array<int, string>  $comments
     * @return array<int, string>
     */
    private function limitComments(array $comments): array
    {
        if (count($comments) > 500) {
            throw ValidationException::withMessages([
                'feedback_text' => 'A single analysis can contain at most 500 feedback comments.',
            ]);
        }

        return $comments;
    }
}
