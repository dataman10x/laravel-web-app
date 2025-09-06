<?php

use App\Http\Controllers\Api\Server\ServerAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

/**
 * muted migrate function.
 * Now done through _init dir
 */
// Route::post('/master-init', [ServerAdminController::class, 'migrateSchema']);

Route::post('/master-clear', [ServerAdminController::class, 'clear']);

Route::post('/master-regenerate', [ServerAdminController::class, 'regenerate']);

Route::post('/master-link',  [ServerAdminController::class, 'link']);

Route::post("/update-schema", [ServerAdminController::class, 'updateSchema'])->name('update.schema');

Route::post("/maintenance-activate", [ServerAdminController::class, 'down'])->name('maintenance.down');

Route::post("/maintenance-deactivate", [ServerAdminController::class, 'up'])->name('maintenance.up');



/**
 * Telegram Bot API
 */

// Route::post("/telegram-webhook", [ServerAdminController::class, 'telegramWebhook'])->name('telegram.webhook');

Route::prefix('/telegram/webhooks')->group(function() {
// Route::post("/inbound_6349011784", [TelegramController::class, 'inbound'])->name('telegram.inbound');
});

Route::fallback(function() {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint not found. Please check the URL and try again.',
        'error_code' => 404
    ], 404);
})->name('api.fallback');
