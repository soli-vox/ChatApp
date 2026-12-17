<?php

use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\ReadReceiptController;
use Illuminate\Support\Facades\Route;

Route::post(
    '/register',
    [AuthController::class, 'register']
);
Route::post(
    '/login',
    [AuthController::class, 'login']
);

Route::middleware('auth:sanctum')->group(function () {

    Route::get(
        '/me',
        [AuthController::class, 'me']
    );
    Route::post(
        '/logout',
        [AuthController::class, 'logout']
    );

    // Conversation routes
    Route::get(
        '/conversations',
        [ConversationController::class, 'index']
    );
    Route::post(
        '/conversations',
        [ConversationController::class, 'store']
    );
    Route::get(
        '/conversations/{id}',
        [ConversationController::class, 'show']
    );

    // Message routes
    Route::get(
        '/conversations/{conversationId}/messages',
        [MessageController::class, 'index']
    );

    Route::post(
        '/conversations/{conversationId}/messages',
        [MessageController::class, 'store']
    );
    Route::patch(
        '/conversations/{conversationId}/messages/{messageId}',
        [MessageController::class, 'update']
    );

    Route::delete(
        '/conversations/{conversationId}/messages/{messageId}',
        [MessageController::class, 'destroy']
    );

    // Read receipt routes
    Route::post(
        '/conversations/{conversationId}/read',
        [ReadReceiptController::class, 'markAsRead']
    );

    Route::get(
        '/conversations/{conversationId}/unread-count',
        [ReadReceiptController::class, 'unreadCount']
    );
});
