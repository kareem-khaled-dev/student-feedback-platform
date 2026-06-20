<x-layouts::app :title="$analysis->title">
    @php
        $distribution = $analysis->result_json['sentiment_distribution'] ?? [];
        $keywords = $analysis->result_json['top_keywords'] ?? [];
        $topicDistribution = $analysis->result_json['topic_distribution'] ?? [];
        $maxSentiment = max(1, ...array_values($distribution ?: [0]));
        $maxKeyword = max(1, ...(collect($keywords)->pluck('frequency')->all() ?: [1]));
        $maxTopic = max(1, ...(collect($topicDistribution)->pluck('count')->all() ?: [1]));
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Analysis Result</p>
                <h1 class="mt-1 text-2xl font-semibold text-zinc-950 dark:text-white">{{ $analysis->title }}</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">{{ $analysis->total_comments }} comments analyzed from {{ $analysis->input_type }} input.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('analyses.export.csv', $analysis) }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">Export CSV</a>
                <a href="{{ route('analyses.export.summary', $analysis) }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium hover:bg-zinc-50 dark:border-zinc-700 dark:hover:bg-zinc-800">Export Report</a>
                <a href="{{ route('analyses.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">New Analysis</a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-5">
            @foreach (['total' => $analysis->total_comments, 'positive' => $distribution['positive'] ?? 0, 'negative' => $distribution['negative'] ?? 0, 'neutral' => $distribution['neutral'] ?? 0, 'mixed' => $distribution['mixed'] ?? 0] as $label => $value)
                <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                    <p class="text-sm capitalize text-zinc-500 dark:text-zinc-400">{{ $label }}</p>
                    <p class="mt-2 text-2xl font-semibold text-zinc-950 dark:text-white">{{ $value }}</p>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <section class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Sentiment Distribution</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($distribution as $label => $count)
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <span class="capitalize">{{ $label }}</span>
                                <span>{{ $count }}</span>
                            </div>
                            <div class="h-2 rounded bg-zinc-100 dark:bg-zinc-800">
                                <div class="h-2 rounded bg-blue-600" style="width: {{ ($count / $maxSentiment) * 100 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Top Keywords</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($keywords as $keyword)
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <span>{{ $keyword['keyword'] ?? '' }}</span>
                                <span>{{ $keyword['frequency'] ?? 0 }}</span>
                            </div>
                            <div class="h-2 rounded bg-zinc-100 dark:bg-zinc-800">
                                <div class="h-2 rounded bg-emerald-600" style="width: {{ (($keyword['frequency'] ?? 0) / $maxKeyword) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">No keywords returned.</p>
                    @endforelse
                </div>
            </section>

            <section class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Topic Frequency</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($topicDistribution as $topic)
                        <div>
                            <div class="mb-1 flex justify-between text-sm">
                                <span>{{ $topic['topic'] ?? '' }}</span>
                                <span>{{ $topic['count'] ?? 0 }}</span>
                            </div>
                            <div class="h-2 rounded bg-zinc-100 dark:bg-zinc-800">
                                <div class="h-2 rounded bg-cyan-600" style="width: {{ (($topic['count'] ?? 0) / $maxTopic) * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">No topics returned.</p>
                    @endforelse
                </div>
            </section>
        </div>

        <section class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
            <h2 class="font-semibold text-zinc-950 dark:text-white">Generated Summary</h2>
            <p class="mt-3 text-sm leading-6 text-zinc-700 dark:text-zinc-300">{{ $analysis->summary ?? 'No summary was returned by the NLP service.' }}</p>
        </section>

        <section class="space-y-4">
            <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="font-semibold text-zinc-950 dark:text-white">Detailed Feedback Table</h2>
                    <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">Filter comments and expand a row to explain NLP pipeline steps.</p>
                </div>

                <form method="GET" action="{{ route('analyses.show', $analysis) }}" class="grid gap-2 md:grid-cols-4">
                    <input name="search" value="{{ request('search') }}" placeholder="Search feedback" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                    <select name="sentiment" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="">All sentiments</option>
                        @foreach ($sentiments as $sentiment)
                            <option value="{{ $sentiment }}" @selected(request('sentiment') === $sentiment)>{{ $sentiment }}</option>
                        @endforeach
                    </select>
                    <select name="topic" class="rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                        <option value="">All topics</option>
                        @foreach ($topics as $topic)
                            <option value="{{ $topic }}" @selected(request('topic') === $topic)>{{ $topic }}</option>
                        @endforeach
                    </select>
                    <button class="rounded-lg bg-zinc-950 px-3 py-2 text-sm font-medium text-white dark:bg-zinc-100 dark:text-zinc-950">Apply</button>
                </form>
            </div>

            <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                <table class="w-full text-left text-sm">
                    <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                        <tr>
                            <th class="px-4 py-3">Original Feedback</th>
                            <th class="px-4 py-3">Sentiment</th>
                            <th class="px-4 py-3"><a href="{{ request()->fullUrlWithQuery(['sort' => 'score']) }}">Score</a></th>
                            <th class="px-4 py-3">Topics</th>
                            <th class="px-4 py-3">Pipeline</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($items as $item)
                            <tr class="align-top">
                                <td class="max-w-xl px-4 py-3 text-zinc-950 dark:text-white">{{ $item->original_text }}</td>
                                <td class="px-4 py-3">{{ $item->sentiment ?? 'N/A' }}</td>
                                <td class="px-4 py-3">{{ $item->sentiment_score ?? 'N/A' }}</td>
                                <td class="px-4 py-3">{{ implode(', ', $item->topics ?? []) }}</td>
                                <td class="px-4 py-3">
                                    <details class="min-w-72">
                                        <summary class="cursor-pointer text-blue-600 dark:text-blue-400">View</summary>
                                        <dl class="mt-3 space-y-3 text-xs">
                                            <div><dt class="font-medium">Cleaned Text</dt><dd class="mt-1">{{ $item->cleaned_text }}</dd></div>
                                            <div><dt class="font-medium">Tokens</dt><dd class="mt-1">{{ implode(', ', $item->tokens ?? []) }}</dd></div>
                                            <div><dt class="font-medium">After Stopword Removal</dt><dd class="mt-1">{{ implode(', ', $item->filtered_tokens ?? []) }}</dd></div>
                                            <div><dt class="font-medium">Lemmatized Tokens</dt><dd class="mt-1">{{ implode(', ', $item->lemmas ?? []) }}</dd></div>
                                            <div><dt class="font-medium">Keywords</dt><dd class="mt-1">{{ implode(', ', $item->keywords ?? []) }}</dd></div>
                                        </dl>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-zinc-500 dark:text-zinc-400">No comments match the selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $items->links() }}
        </section>
    </div>
</x-layouts::app>
