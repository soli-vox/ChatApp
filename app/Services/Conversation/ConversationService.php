<?php

namespace App\Services\Conversation;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ConversationService
{
    /**
     * Get conversations belonging to a user.
     */
    public function getUserConversations(User $user): LengthAwarePaginator
    {
        return $user->conversations()
            ->with(['participants.user'])
            ->withCount('messages')
            ->latest('updated_at')
            ->paginate(20);
    }

    /**
     * Create a direct or group conversation.
     */
    public function create(User $user, array $data): array
    {
        return DB::transaction(function () use ($user, $data) {

            $participantIds = $data['participant_ids'];

            // Check whether a direct conversation already exists.
            if ($data['type'] === 'direct') {

                $otherUserId = $participantIds[0];

                $existingConversation = Conversation::query()
                    ->where('type', 'direct')
                    ->whereHas('participants', function ($query) use ($user) {
                        $query->where('user_id', $user->id);
                    })
                    ->whereHas('participants', function ($query) use ($otherUserId) {
                        $query->where('user_id', $otherUserId);
                    })
                    ->whereDoesntHave('participants', function ($query) use ($user, $otherUserId) {
                        $query->whereNotIn('user_id', [
                            $user->id,
                            $otherUserId,
                        ]);
                    })
                    ->first();

                if ($existingConversation) {
                    return [
                        'conversation' => $existingConversation->load([
                            'participants.user',
                        ]),
                        'created' => false,
                    ];
                }
            }

            // Create the conversation.
            $conversation = Conversation::create([
                'type' => $data['type'],
                'name' => $data['name'] ?? null,
                'created_by' => $user->id,
            ]);

            // Add the creator.
            $conversation->participants()->create([
                'user_id' => $user->id,
                'role' => $data['type'] === 'group' ? 'admin' : 'member',
            ]);

            // Add other participants.
            foreach ($participantIds as $participantId) {
                $conversation->participants()->create([
                    'user_id' => $participantId,
                    'role' => 'member',
                ]);
            }

            return [
                'conversation' => $conversation->load([
                    'participants.user',
                ]),
                'created' => true,
            ];
        });
    }

    /**
     * Find a conversation accessible to the user.
     */
    public function findForUser(User $user, int $conversationId): Conversation
    {
        return $user->conversations()
            ->where('conversations.id', $conversationId)
            ->with(['participants.user'])
            ->withCount('messages')
            ->firstOrFail();
    }
}
