<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Conversation\StoreConversationRequest;
use App\Http\Resources\ConversationResource;
use App\Services\Conversation\ConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function __construct(
        protected ConversationService $conversationService
    ) {}

    /**
     * List authenticated user's conversations.
     */
    public function index(Request $request): JsonResponse
    {
        $conversations = $this->conversationService
            ->getUserConversations($request->user());

        return response()->json([
            'success' => true,
            'message' => 'Conversations retrieved successfully.',
            'data' => ConversationResource::collection($conversations),
        ]);
    }

    /**
     * Create a conversation.
     */
    public function store(StoreConversationRequest $request): JsonResponse
    {
        $result = $this->conversationService->create(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'success' => true,
            'message' => $result['created']
                ? 'Conversation created successfully.'
                : 'Existing conversation retrieved successfully.',
            'data' => new ConversationResource($result['conversation']),
        ], $result['created'] ? 201 : 200);
    }

    /**
     * Show a specific conversation.
     */
    public function show(Request $request, int $id): JsonResponse
    {
        $conversation = $this->conversationService->findForUser(
            $request->user(),
            $id
        );

        return response()->json([
            'success' => true,
            'message' => 'Conversation retrieved successfully.',
            'data' => new ConversationResource($conversation),
        ]);
    }
}
