<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WazuhIngestController;

Route::post('/wazuh/alerts', [WazuhIngestController::class, 'store']);
Route::post('/wazuh/webhook', [\App\Http\Controllers\Api\WazuhWebhookController::class, 'handle']);

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});
