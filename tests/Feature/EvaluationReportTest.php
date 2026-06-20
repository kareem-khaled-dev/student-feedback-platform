<?php

use App\Models\EvaluationReport;
use App\Models\User;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

test('users can evaluate the nlp service with a labeled dataset', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/v1/analyze-batch' => Http::response(evaluationNlpBatchResponse(), 200),
    ]);

    $file = UploadedFile::fake()->createWithContent('evaluation.csv', implode("\n", [
        'id,feedback,expected_sentiment',
        '1,The exam was hard,Negative',
        '2,The lecture was clear,Positive',
        '3,The grading was unfair,Negative',
        '4,The class starts on Monday,Neutral',
    ]));

    $response = $this
        ->actingAs(User::factory()->create())
        ->post(route('evaluation-reports.store'), [
            'title' => 'Negative Label Test',
            'dataset_file' => $file,
        ]);

    $report = EvaluationReport::with('items')->first();

    $response->assertRedirect(route('evaluation-reports.show', $report));
    $this->assertModelExists($report);
    expect($report)
        ->title->toBe('Negative Label Test')
        ->total_items->toBe(4)
        ->correct_items->toBe(2)
        ->accuracy->toBe(0.5)
        ->precision->toBe(0.5)
        ->recall->toBe(0.5)
        ->f1_score->toBe(0.5)
        ->true_positives->toBe(1)
        ->false_positives->toBe(1)
        ->false_negatives->toBe(1);
    expect($report->items)->toHaveCount(4);

    $this
        ->actingAs($report->user)
        ->get(route('evaluation-reports.show', $report))
        ->assertOk()
        ->assertSee('Cleaned Text')
        ->assertSee('exam hard')
        ->assertSee('exam, hard')
        ->assertSee('Assessment');

    Http::assertSent(fn (Request $request): bool => str_ends_with($request->url(), '/api/v1/analyze-batch')
        && $request['items'][0]['feedback'] === 'The exam was hard'
        && $request['items'][1]['feedback'] === 'The lecture was clear');
});

test('evaluation csv uploads must include a supported label column', function () {
    Http::preventStrayRequests();

    $file = UploadedFile::fake()->createWithContent('evaluation.csv', "id,feedback,wrong_column\n1,The exam was hard,Negative\n");

    $response = $this
        ->actingAs(User::factory()->create())
        ->from(route('evaluation-reports.create'))
        ->post(route('evaluation-reports.store'), [
            'title' => 'Invalid Evaluation',
            'dataset_file' => $file,
        ]);

    $response->assertRedirect(route('evaluation-reports.create'));
    $response->assertInvalid(['dataset_file']);
});

test('evaluation service connection failures return a validation error', function () {
    Http::preventStrayRequests();
    Http::fake([
        '*/api/v1/analyze-batch' => Http::failedConnection(),
    ]);

    $file = UploadedFile::fake()->createWithContent('evaluation.csv', "id,feedback,sentiment\n1,The exam was hard,Negative\n");

    $response = $this
        ->actingAs(User::factory()->create())
        ->from(route('evaluation-reports.create'))
        ->post(route('evaluation-reports.store'), [
            'title' => 'Service Down',
            'dataset_file' => $file,
        ]);

    $response->assertRedirect(route('evaluation-reports.create'));
    $response->assertInvalid(['dataset_file']);
});

test('users can export evaluation rows', function () {
    $user = User::factory()->create();
    $report = EvaluationReport::factory()
        ->for($user)
        ->hasItems(1)
        ->create(['title' => 'Export Evaluation']);

    $response = $this
        ->actingAs($user)
        ->get(route('evaluation-reports.export.csv', $report));

    $response->assertOk();
    expect($response->streamedContent())
        ->toContain('Expected Label')
        ->toContain('The exam was hard.');
});

function evaluationNlpBatchResponse(): array
{
    return [
        'total_comments' => 4,
        'items' => [
            [
                'id' => 1,
                'original_text' => 'The exam was hard',
                'cleaned_text' => 'exam hard',
                'tokens' => ['exam', 'hard'],
                'filtered_tokens' => ['exam', 'hard'],
                'lemmas' => ['exam', 'hard'],
                'sentiment' => ['label' => 'Negative', 'score' => -0.7],
                'keywords' => ['exam', 'hard'],
                'topics' => ['Assessment'],
            ],
            [
                'id' => 2,
                'original_text' => 'The lecture was clear',
                'cleaned_text' => 'lecture clear',
                'tokens' => ['lecture', 'clear'],
                'filtered_tokens' => ['lecture', 'clear'],
                'lemmas' => ['lecture', 'clear'],
                'sentiment' => ['label' => 'Negative', 'score' => -0.2],
                'keywords' => ['lecture', 'clear'],
                'topics' => ['Lecture'],
            ],
            [
                'id' => 3,
                'original_text' => 'The grading was unfair',
                'cleaned_text' => 'grading unfair',
                'tokens' => ['grading', 'unfair'],
                'filtered_tokens' => ['grading', 'unfair'],
                'lemmas' => ['grading', 'unfair'],
                'sentiment' => ['label' => 'Positive', 'score' => 0.3],
                'keywords' => ['grading', 'unfair'],
                'topics' => ['Assessment'],
            ],
            [
                'id' => 4,
                'original_text' => 'The class starts on Monday',
                'cleaned_text' => 'class starts monday',
                'tokens' => ['class', 'starts', 'monday'],
                'filtered_tokens' => ['class', 'starts', 'monday'],
                'lemmas' => ['class', 'start', 'monday'],
                'sentiment' => ['label' => 'Neutral', 'score' => 0.0],
                'keywords' => ['class', 'monday'],
                'topics' => ['Timing'],
            ],
        ],
    ];
}
