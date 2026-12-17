<?php

namespace App\Services\Conversation;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Support\Carbon;

class ReadReceiptService
{
    /**
     * Mark all messages in a conversation as read.
     */
    public function markAsRead(
        User $user,
        int $conversationId
    ): Carbon {

        $conversation = $user->conversations()
            ->where('conversations.id', $conversationId)
            ->firstOrFail();

        $readAt = now();

        $user->conversationParticipants()
            ->where('conversation_id', $conversation->id)
            ->update([
                'last_read_at' => $readAt,
            ]);

        return $readAt;
    }

    /**
     * Count unread messages in a conversation.
     */
    public function getUnreadCount(
        User $user,
        int $conversationId
    ): int {

        $participant = $user->conversationParticipants()
            ->where('conversation_id', $conversationId)
            ->firstOrFail();

        $messages = Conversation::findOrFail($conversationId)
            ->messages()
            ->where('sender_id', '!=', $user->id);

        if ($participant->last_read_at) {
            $messages->where(
                'created_at',
                '>',
                $participant->last_read_at
            );
        }

        return $messages->count();
    }
}
