<?php

use App\Http\Controllers\Api\AiCallbackController;
use Illuminate\Support\Facades\Route;

Route::post('/ai-callback', AiCallbackController::class)
    ->middleware('throttle:60,1')
    ->name('api.ai.callback');