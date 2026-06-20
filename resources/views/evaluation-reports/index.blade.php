<x-layouts::app :title="__('Evaluation Reports')">
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-zinc-950 dark:text-white">Evaluation Reports</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Browse saved NLP service classification tests.</p>
            </div>
            <a href="{{ route('evaluation-reports.create') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">New Evaluation</a>
        </div>

        <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50 text-zinc-600 dark:bg-zinc-900 dark:text-zinc-300">
                    <tr>
                        <th class="px-4 py-3">Title</th>
                        <th class="px-4 py-3">Rows</th>
                        <th class="px-4 py-3">Accuracy</th>
                        <th class="px-4 py-3">Precision</th>
                        <th class="px-4 py-3">Recall</th>
                        <th class="px-4 py-3">F1</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                    @forelse ($reports as $report)
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-950 dark:text-white">{{ $report->title }}</td>
                            <td class="px-4 py-3">{{ $report->total_items }}</td>
                            <td class="px-4 py-3">{{ number_format($report->accuracy * 100, 2) }}%</td>
                            <td class="px-4 py-3">{{ number_format($report->precision * 100, 2) }}%</td>
                            <td class="px-4 py-3">{{ number_format($report->recall * 100, 2) }}%</td>
                            <td class="px-4 py-3">{{ number_format($report->f1_score * 100, 2) }}%</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('evaluation-reports.show', $report) }}" class="text-blue-600 dark:text-blue-400">View</a>
                                    <form method="POST" action="{{ route('evaluation-reports.destroy', $report) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 dark:text-red-400">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-zinc-500 dark:text-zinc-400">No evaluation reports yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $reports->links() }}
    </div>
</x-layouts::app>
