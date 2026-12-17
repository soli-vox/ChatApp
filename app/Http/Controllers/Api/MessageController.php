<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\StoreMessageRequest;
use App\Http\Requests\Message\UpdateMessageRequest;
use App\Http\Resources\MessageResource;
use App\Services\Message\MessageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function __construct(
        protected MessageService $messageService
    ) {}

    /**
     * Retrieve conversation messages.
     */
    public function index(Request $request, int $conversationId)
    {
        $messages = $this->messageService->getConversationMessages(
            $request->user(),
            $conversationId
        );

        return MessageResource::collection($messages)
            ->additional([
                'success' => true,
                'message' => 'Messages retrieved successfully.',
            ]);
    }

    /**
     * Send a new message.
     */
    public function store(
        StoreMessageRequest $request,
        int $conversationId
    ) {
        $message = $this->messageService->send(
            $request->user(),
            $conversationId,
            $request->validated()
        );

        $message->load(['sender', 'replyTo.sender']);

        return (new MessageResource($message))
            ->additional([
                'success' => true,
                'message' => 'Message sent successfully.',
            ])
            ->response()
            ->setStatusCode(201);
    }
    /**
     * Edit an existing message.
     */
    public function update(
        UpdateMessageRequest $request,
        int $conversationId,
        int $messageId
    ): JsonResponse {

        $message = $this->messageService->update(
            $request->user(),
            $conversationId,
            $messageId,
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => 'Message updated successfully.',
            'data' => new MessageResource($message),
        ]);
    }

    /**
     * Delete an existing message.
     */
    public function destroy(
        Request $request,
        int $conversationId,
        int $messageId
    ): JsonResponse {

        $this->messageService->delete(
            $request->user(),
            $conversationId,
            $messageId
        );

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully.',
            'data' => null,
        ]);
    }
}
