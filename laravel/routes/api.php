<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ScrapeIngestController;

Route::middleware('scrape.secret')
    ->post('/scrape/ingest', [ScrapeIngestController::class, 'ingest']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
