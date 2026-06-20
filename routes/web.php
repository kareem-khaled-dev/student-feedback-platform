<?php

use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\ApiStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluationReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::get('api-status', ApiStatusController::class)->name('api-status');
    Route::get('analyses/{analysis}/export.csv', [AnalysisController::class, 'exportCsv'])->name('analyses.export.csv');
    Route::get('analyses/{analysis}/summary.txt', [AnalysisController::class, 'exportSummary'])->name('analyses.export.summary');
    Route::resource('analyses', AnalysisController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    Route::get('evaluation-reports/{evaluationReport}/export.csv', [EvaluationReportController::class, 'exportCsv'])->name('evaluation-reports.export.csv');
    Route::resource('evaluation-reports', EvaluationReportController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
});

require __DIR__.'/settings.php';
