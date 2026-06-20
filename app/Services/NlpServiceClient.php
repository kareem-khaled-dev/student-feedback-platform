<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class NlpServiceClient
{
    /**
     * @param  array<int, array{id: int, feedback: string}>  $items
     * @return array<string, mixed>
     */
    public function analyzeBatch(array $items): array
    {
        return $this->request()
            ->post('/api/v1/analyze-batch', ['items' => $items])
            ->throw()
            ->json();
    }

    /**
     * @return array<string, mixed>
     */
    public function health(): array
    {
        return $this->request()
            ->get('/health')
            ->throw()
            ->json();
    }

    public function docsUrl(): string
    {
        return rtrim((string) config('services.nlp.base_url'), '/').'/docs';
    }

    private function request(): PendingRequest
    {
        $request = Http::baseUrl((string) config('services.nlp.base_url'))
            ->acceptJson()
            ->asJson()
            ->timeout((int) config('services.nlp.timeout'))
            ->connectTimeout((int) config('services.nlp.connect_timeout'))
            ->retry([100, 500, 1000]);

        if (filled(config('services.nlp.api_key'))) {
            $request->withHeader('X-API-Key', (string) config('services.nlp.api_key'));
        }

        return $request;
    }
}
