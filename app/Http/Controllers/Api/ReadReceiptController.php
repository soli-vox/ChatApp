<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Conversation\ReadReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReadReceiptController extends Controller
{
    public function __construct(
        protected ReadReceiptService $readReceiptService
    ) {}

    /**
     * Mark conversation messages as read.
     */
    public function markAsRead(
        Request $request,
        int $conversationId
    ): JsonResponse {

        $readAt = $this->readReceiptService->markAsRead(
            $request->user(),
            $conversationId
        );

        return response()->json([
            'success' => true,
            'message' => 'Messages marked as read.',
            'data' => [
                'conversation_id' => $conversationId,
                'last_read_at' => $readAt,
                'unread_count' => 0,
            ],
        ]);
    }

    /**
     * Retrieve unread message count.
     */
    public function unreadCount(
        Request $request,
        int $conversationId
    ): JsonResponse {

        $count = $this->readReceiptService->getUnreadCount(
            $request->user(),
            $conversationId
        );

        return response()->json([
            'success' => true,
            'message' => 'Unread message count retrieved successfully.',
            'data' => [
                'conversation_id' => $conversationId,
                'unread_count' => $count,
            ],
        ]);
    }
}
