<x-layouts::app :title="$report->title">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Evaluation Report</p>
                <h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">{{ $report->title }}</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Precision, Recall, and F1 are calculated for the {{ $report->target_label }} class.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('evaluation-reports.export.csv', $report) }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">Export CSV</a>
                <a href="{{ route('evaluation-reports.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">New Evaluation</a>
            </div>
        </div>

        @php
            $metricCards = [
                'Accuracy' => [
                    'value' => $report->accuracy,
                    'interpretation' => 'Overall share of rows where the predicted sentiment matched the true label.',
                ],
                'Precision' => [
                    'value' => $report->precision,
                    'interpretation' => 'Of rows predicted as Negative, how many were truly Negative.',
                ],
                'Recall' => [
                    'value' => $report->recall,
                    'interpretation' => 'Of truly Negative rows, how many the service detected as Negative.',
                ],
                'F1-Score' => [
                    'value' => $report->f1_score,
                    'interpretation' => 'Balanced score combining Negative precision and recall.',
                ],
            ];
        @endphp

        <div class="grid gap-4 md:grid-cols-4">
            @foreach ($metricCards as $label => $metric)
                <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
                    <p class="mt-2 text-3xl font-semibold text-zinc-950 dark:text-white">{{ number_format($metric['value'] * 100, 2) }}%</p>
                    <p class="mt-3 text-xs leading-5 text-zinc-500 dark:text-zinc-400">{{ $metric['interpretation'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 md:grid-cols-5">
            @foreach (['Rows' => $report->total_items, 'Correct' => $report->correct_items, 'TP' => $report->true_positives, 'FP' => $report->false_positives, 'FN' => $report->false_negatives] as $label => $value)
                <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-semibold text-zinc-950 dark:text-white">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <section class="space-y-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Expected vs Predicted</h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Audit each evaluated row and filter mistakes.</p>
                </div>

                <form method="GET" action="{{ route('evaluation-reports.show', $report) }}" class="grid gap-2 md:grid-cols-4">
                    <select name="expected" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="">All expected</option>
                        @foreach ($labels as $label)
                            <option value="{{ $label }}" @selected(request('expected') === $label)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="predicted" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="">All predicted</option>
                        @foreach ($labels as $label)
                            <option value="{{ $label }}" @selected(request('predicted') === $label)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <select name="result" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="">All results</option>
                        <option value="correct" @selected(request('result') === 'correct')>Correct</option>
                        <option value="wrong" @selected(request('result') === 'wrong')>Wrong</option>
                    </select>
                    <button class="rounded-lg bg-zinc-950 px-3 py-2 text-sm font-medium text-white dark:bg-zinc-100 dark:text-zinc-950">Apply</button>
                </form>
            </div>

            <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                        <tr>
                            <th class="px-4 py-3">Feedback</th>
                            <th class="px-4 py-3">Expected</th>
                            <th class="px-4 py-3">Predicted</th>
                            <th class="px-4 py-3">Score</th>
                            <th class="px-4 py-3">Result</th>
                            <th class="px-4 py-3">Pipeline</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($items as $item)
                            @php
                                $payload = $item->analysis_payload ?? [];
                                $tokens = data_get($payload, 'tokens', []);
                                $filteredTokens = data_get($payload, 'filtered_tokens', []);
                                $lemmas = data_get($payload, 'lemmas', []);
                                $keywords = data_get($payload, 'keywords', []);
                                $topics = data_get($payload, 'topics', []);
                            @endphp

                            <tr class="align-top">
                                <td class="max-w-xl px-4 py-3 text-zinc-950 dark:text-white">{{ $item->feedback }}</td>
                                <td class="px-4 py-3">{{ $item->expected_label }}</td>
                                <td class="px-4 py-3">{{ $item->predicted_label ?? 'N/A' }}</td>
                                <td class="px-4 py-3">{{ $item->predicted_score ?? 'N/A' }}</td>
                                <td class="px-4 py-3">
                                    <span class="{{ $item->is_correct ? 'text-green-600' : 'text-red-600' }}">{{ $item->is_correct ? 'Correct' : 'Wrong' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <details class="min-w-72">
                                        <summary class="cursor-pointer text-blue-600 dark:text-blue-400">View</summary>
                                        <dl class="mt-3 space-y-3 text-xs">
                                            <div><dt class="font-medium">Original Text</dt><dd class="mt-1">{{ data_get($payload, 'original_text', $item->feedback) }}</dd></div>
                                            <div><dt class="font-medium">Cleaned Text</dt><dd class="mt-1">{{ data_get($payload, 'cleaned_text', 'N/A') }}</dd></div>
                                            <div><dt class="font-medium">Tokens</dt><dd class="mt-1">{{ $tokens === [] ? 'N/A' : implode(', ', $tokens) }}</dd></div>
                                            <div><dt class="font-medium">After Stopword Removal</dt><dd class="mt-1">{{ $filteredTokens === [] ? 'N/A' : implode(', ', $filteredTokens) }}</dd></div>
                                            <div><dt class="font-medium">Lemmatized Tokens</dt><dd class="mt-1">{{ $lemmas === [] ? 'N/A' : implode(', ', $lemmas) }}</dd></div>
                                            <div><dt class="font-medium">Sentiment Score</dt><dd class="mt-1">{{ data_get($payload, 'sentiment.score', $item->predicted_score ?? 'N/A') }}</dd></div>
                                            <div><dt class="font-medium">Keywords</dt><dd class="mt-1">{{ $keywords === [] ? 'N/A' : implode(', ', $keywords) }}</dd></div>
                                            <div><dt class="font-medium">Topics</dt><dd class="mt-1">{{ $topics === [] ? 'N/A' : implode(', ', $topics) }}</dd></div>
                                        </dl>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-zinc-500 dark:text-zinc-400">No rows match the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </section>
    </div>
</x-layouts::app>
