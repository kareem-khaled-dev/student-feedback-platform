<x-layouts::app :title="__('Analysis History')">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-zinc-950 dark:text-white">Analysis History</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Reopen previous reports or remove demo runs.</p>
            </div>
            <a href="{{ route('analyses.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">New Analysis</a>
        </div>

        <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Comments</th>
                        <th class="px-4 py-3">Sentiment</th>
                        <th class="px-4 py-3">Created</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($analyses as $analysis)
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-950 dark:text-white">{{ $analysis->title }}</td>
                            <td class="px-4 py-3">{{ $analysis->total_comments }}</td>
                            <td class="px-4 py-3">{{ $analysis->main_sentiment ?? 'N/A' }}</td>
                            <td class="px-4 py-3">{{ $analysis->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('analyses.show', $analysis) }}" class="text-blue-600 dark:text-blue-400">View</a>
                                    <form method="POST" action="{{ route('analyses.destroy', $analysis) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-zinc-500 dark:text-zinc-400">No analyses yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $analyses->links() }}
    </div>
</x-layouts::app>
