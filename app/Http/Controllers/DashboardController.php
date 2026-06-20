<?php

namespace App\Http\Controllers;

use App\Models\Analysis;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $analyses = Analysis::query()->whereBelongsTo($request->user());

        return view('dashboard', [
            'totalReports' => (clone $analyses)->count(),
            'totalComments' => (clone $analyses)->sum('total_comments'),
            'averageSentiment' => (clone $analyses)
                ->selectRaw('main_sentiment, COUNT(*) as aggregate')
                ->whereNotNull('main_sentiment')
                ->groupBy('main_sentiment')
                ->orderByDesc('aggregate')
                ->value('main_sentiment'),
            'recentAnalyses' => (clone $analyses)->latest()->limit(5)->get(),
        ]);
    }
}
