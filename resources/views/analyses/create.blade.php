<x-layouts::app :title="__('New Analysis')">
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-950 dark:text-white">New Analysis</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Use pasted feedback, a CSV file with a feedback column, or the demo dataset.</p>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-900 dark:bg-red-950 dark:text-red-200">
                <ul class="list-disc space-y-1 ps-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('analyses.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            @csrf

            <div>
                <label for="title" class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Analysis title</label>
                <input id="title" name="title" value="{{ old('title', 'Course Feedback - Week 5') }}" class="mt-2 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" required>
            </div>

            <fieldset class="space-y-2">
                <legend class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Input method</legend>
                <div class="grid gap-2 md:grid-cols-3">
                    @foreach (['text' => 'Paste Text', 'csv' => 'Upload CSV', 'demo' => 'Demo Dataset'] as $value => $label)
                        <label class="flex items-center gap-2 rounded-lg border border-zinc-200 p-3 text-sm dark:border-zinc-700">
                            <input type="radio" name="input_type" value="{{ $value }}" @checked(old('input_type', 'text') === $value)>
                            <span>{{ $label }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div>
                <label for="feedback_text" class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Paste student feedback</label>
                <textarea id="feedback_text" name="feedback_text" rows="8" class="mt-2 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" placeholder="The course was useful, but the assignments were too many.">{{ old('feedback_text') }}</textarea>
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Put each comment on a new line for batch analysis.</p>
            </div>

            <div>
                <label for="csv_file" class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Upload CSV file</label>
                <input id="csv_file" type="file" name="csv_file" accept=".csv,text/csv" class="mt-2 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Required column: feedback.</p>
            </div>

            <details class="rounded-lg border border-zinc-200 p-4 dark:border-zinc-700">
                <summary class="cursor-pointer text-sm font-medium text-zinc-900 dark:text-zinc-100">Preview demo dataset</summary>
                <pre class="mt-3 whitespace-pre-wrap text-sm text-zinc-600 dark:text-zinc-300">{{ $demoFeedback }}</pre>
            </details>

            <div class="flex justify-end">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Analyze Feedback</button>
            </div>
        </form>
    </div>
</x-layouts::app>
