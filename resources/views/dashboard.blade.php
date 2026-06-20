<x-layouts::app :title="__('Dashboard')">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600 dark:text-blue-400">Smart Student Feedback Analyzer</p>
                <h1 class="mt-1 text-3xl font-semibold text-zinc-950 dark:text-white">Understand student feedback using NLP</h1>
                <p class="mt-2 max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">Paste comments or upload a CSV file, send them to the FastAPI NLP service, then inspect sentiment, keywords, topics, and pipeline steps.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('analyses.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Start New Analysis</a>
                <a href="{{ route('api-status') }}" class="rounded-lg border border-zinc-200 px-4 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800">API Status</a>
            </div>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Total Reports</p>
                <p class="mt-2 text-3xl font-semibold text-zinc-950 dark:text-white">{{ $totalReports }}</p>
            </div>
            <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Comments Analyzed</p>
                <p class="mt-2 text-3xl font-semibold text-zinc-950 dark:text-white">{{ $totalComments }}</p>
            </div>
            <div class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Leading Sentiment</p>
                <p class="mt-2 text-3xl font-semibold text-zinc-950 dark:text-white">{{ $averageSentiment ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="rounded-lg border border-zinc-200 dark:border-zinc-700">
            <div class="flex items-center justify-between border-b border-zinc-200 p-4 dark:border-zinc-700">
                <h2 class="font-semibold text-zinc-950 dark:text-white">Recent Analysis</h2>
                <a href="{{ route('analyses.index') }}" class="text-sm font-medium text-blue-600 dark:text-blue-400">View history</a>
            </div>

            <div class="divide-y divide-zinc-200 dark:divide-zinc-700">
                @forelse ($recentAnalyses as $analysis)
                    <a href="{{ route('analyses.show', $analysis) }}" class="block p-4 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                        <div class="flex flex-col gap-1 md:flex-row md:items-center md:justify-between">
                            <div>
                                <p class="font-medium text-zinc-950 dark:text-white">{{ $analysis->title }}</p>
                                <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $analysis->total_comments }} comments analyzed</p>
                            </div>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $analysis->created_at?->diffForHumans() }}</p>
                        </div>
                    </a>
                @empty
                    <div class="p-4 text-sm text-zinc-500 dark:text-zinc-400">No analysis history yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts::app>
