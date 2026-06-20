<?php

use App\Models\Analysis;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

test('authenticated users can create a manual feedback analysis', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/v1/analyze-batch' => Http::response(nlpBatchResponse(), 200),
    ]);

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('analyses.store'), [
            'title' => 'Week 5 Feedback',
            'input_type' => 'text',
            'feedback_text' => "The lecture was clear.\nThe exam was hard.",
        ]);

    $analysis = Analysis::with('items')->first();

    $response->assertRedirect(route('analyses.show', $analysis));
    $this->assertModelExists($analysis);
    expect($analysis)
        ->title->toBe('Week 5 Feedback')
        ->total_comments->toBe(2)
        ->main_sentiment->toBe('Positive');
    expect($analysis->items)->toHaveCount(2);

    Http::assertSent(fn (Request $request): bool => str_ends_with($request->url(), '/api/v1/analyze-batch')
        && $request['items'][0]['feedback'] === 'The lecture was clear.'
        && $request['items'][1]['feedback'] === 'The exam was hard.');
});

test('users can upload a csv feedback analysis', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/v1/analyze-batch' => Http::response(nlpBatchResponse(), 200),
    ]);

    $file = UploadedFile::fake()->createWithContent('feedback.csv', "id,feedback\n1,The lecture was clear.\n2,The exam was hard.\n");

    $response = $this
        ->actingAs(User::factory()->create())
        ->post(route('analyses.store'), [
            'title' => 'CSV Feedback',
            'input_type' => 'csv',
            'csv_file' => $file,
        ]);

    $response->assertRedirect();
    expect(Analysis::first()->input_type)->toBe('csv');
});

test('csv uploads must include a feedback column', function () {
    Http::preventStrayRequests();

    $file = UploadedFile::fake()->createWithContent('feedback.csv', "id,comment\n1,Missing column\n");

    $response = $this
        ->actingAs(User::factory()->create())
        ->from(route('analyses.create'))
        ->post(route('analyses.store'), [
            'title' => 'Invalid CSV',
            'input_type' => 'csv',
            'csv_file' => $file,
        ]);

    $response->assertRedirect(route('analyses.create'));
    $response->assertInvalid(['csv_file']);
});

test('service connection failures return a validation error', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/v1/analyze-batch' => Http::failedConnection(),
    ]);

    $response = $this
        ->actingAs(User::factory()->create())
        ->from(route('analyses.create'))
        ->post(route('analyses.store'), [
            'title' => 'Week 5 Feedback',
            'input_type' => 'text',
            'feedback_text' => 'The lecture was clear.',
        ]);

    $response->assertRedirect(route('analyses.create'));
    $response->assertInvalid(['feedback_text']);
});

test('users can export analysis csv', function () {
    $user = User::factory()->create();
    $analysis = Analysis::factory()
        ->for($user)
        ->hasItems(1)
        ->create(['title' => 'Export Feedback']);

    $response = $this
        ->actingAs($user)
        ->get(route('analyses.export.csv', $analysis));

    $response->assertOk();
    expect($response->streamedContent())
        ->toContain('Original Feedback')
        ->toContain('The lecture was clear.');
});

function nlpBatchResponse(): array
{
    return [
        'total_comments' => 2,
        'sentiment_distribution' => [
            'positive' => 1,
            'negative' => 1,
            'neutral' => 0,
            'mixed' => 0,
        ],
        'top_keywords' => [
            ['keyword' => 'lecture', 'frequency' => 1],
            ['keyword' => 'exam', 'frequency' => 1],
        ],
        'topic_distribution' => [
            ['topic' => 'Lecture', 'count' => 1],
            ['topic' => 'Assessment', 'count' => 1],
        ],
        'items' => [
            [
                'id' => 1,
                'original_text' => 'The lecture was clear.',
                'cleaned_text' => 'lecture clear',
                'tokens' => ['lecture', 'clear'],
                'filtered_tokens' => ['lecture', 'clear'],
                'lemmas' => ['lecture', 'clear'],
                'sentiment' => ['label' => 'Positive', 'score' => 0.72],
                'keywords' => ['lecture', 'clear'],
                'topics' => ['Lecture'],
            ],
            [
                'id' => 2,
                'original_text' => 'The exam was hard.',
                'cleaned_text' => 'exam hard',
                'tokens' => ['exam', 'hard'],
                'filtered_tokens' => ['exam', 'hard'],
                'lemmas' => ['exam', 'hard'],
                'sentiment' => ['label' => 'Negative', 'score' => -0.67],
                'keywords' => ['exam', 'hard'],
                'topics' => ['Assessment'],
            ],
        ],
        'summary' => 'Students praised lectures and raised concerns about exams.',
    ];
}
