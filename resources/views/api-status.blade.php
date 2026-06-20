<x-layouts::app :title="__('API Status')">
    <div class="mx-auto max-w-3xl space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-zinc-950 dark:text-white">NLP Microservice Status</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Laravel calls this FastAPI service for health checks and feedback analysis.</p>
        </div>

        <div class="rounded-lg border border-zinc-200 p-5 dark:border-zinc-700">
            <dl class="grid gap-4 text-sm md:grid-cols-2">
                <div>
                    <dt class="text-zinc-500 dark:text-zinc-400">Status</dt>
                    <dd class="mt-1 font-medium {{ $status['online'] ? 'text-green-600' : 'text-red-600' }}">{{ $status['message'] }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-500 dark:text-zinc-400">Base URL</dt>
                    <dd class="mt-1 font-mono text-zinc-950 dark:text-white">{{ $baseUrl }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-500 dark:text-zinc-400">Service</dt>
                    <dd class="mt-1 text-zinc-950 dark:text-white">{{ $status['payload']['service'] ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-zinc-500 dark:text-zinc-400">Version</dt>
                    <dd class="mt-1 text-zinc-950 dark:text-white">{{ $status['payload']['version'] ?? 'N/A' }}</dd>
                </div>
            </dl>

            <a href="{{ $docsUrl }}" target="_blank" class="mt-5 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Open FastAPI Docs</a>
        </div>
    </div>
</x-layouts::app>
