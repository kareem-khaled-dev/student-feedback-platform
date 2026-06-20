<?php

namespace App\Http\Controllers;

use App\Services\NlpServiceClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\View\View;

class ApiStatusController extends Controller
{
    public function __invoke(NlpServiceClient $client): View
    {
        $status = [
            'online' => false,
            'message' => 'The FastAPI NLP service is unavailable.',
            'payload' => [],
        ];

        try {
            $status = [
                'online' => true,
                'message' => 'Online',
                'payload' => $client->health(),
            ];
        } catch (ConnectionException|RequestException) {
            //
        }

        return view('api-status', [
            'status' => $status,
            'baseUrl' => config('services.nlp.base_url'),
            'docsUrl' => $client->docsUrl(),
        ]);
    }
}
