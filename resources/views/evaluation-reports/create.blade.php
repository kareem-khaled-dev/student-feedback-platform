<x-layouts::app :title="__('New Evaluation')">
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-950 dark:text-white">New NLP Service Evaluation</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Upload a labeled CSV dataset. Laravel sends feedback to FastAPI, compares predicted labels with the true labels, then stores Accuracy, Precision, Recall, and F1-Score for the report.</p>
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

        <form method="POST" action="{{ route('evaluation-reports.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            @csrf

            <div>
                <label for="title" class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Report title</label>
                <input id="title" name="title" value="{{ old('title', 'Negative Sentiment Evaluation') }}" class="mt-2 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" required>
            </div>

            <div>
                <label for="dataset_file" class="text-sm font-medium text-zinc-900 dark:text-zinc-100">Labeled CSV dataset</label>
                <input id="dataset_file" type="file" name="dataset_file" accept=".csv,text/csv" class="mt-2 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900" required>
                <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">Required columns: feedback and a label column named sentiment, expected_sentiment, true_sentiment, label, or classification.</p>
            </div>

            <div class="rounded-lg bg-zinc-50 p-4 text-sm text-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">
                <p class="font-medium">Example CSV</p>
                <pre class="mt-2 overflow-x-auto">id,feedback,expected_sentiment
1,The lecture was clear and useful,Positive
2,The exam was unfair and hard,Negative
3,The lecture time is suitable,Neutral</pre>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Run Evaluation</button>
            </div>
        </form>
    </div>
</x-layouts::app>
