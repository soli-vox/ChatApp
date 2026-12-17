<?php

namespace App\Services\Message;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MessageService
{
    /**
     * Retrieve messages belonging to a conversation.
     */
    public function getConversationMessages(
        User $user,
        int $conversationId
    ): LengthAwarePaginator {

        $conversation = $this->findConversationForUser(
            $user,
            $conversationId
        );

        return $conversation->messages()
            ->with(['sender', 'replyTo.sender'])
            ->latest()
            ->paginate(30);
    }

    /**
     * Send a message to a conversation.
     */
    public function send(
        User $user,
        int $conversationId,
        array $data
    ): Message {

        return DB::transaction(function () use (
            $user,
            $conversationId,
            $data
        ) {

            $conversation = $this->findConversationForUser(
                $user,
                $conversationId
            );

            // Ensure the replied message belongs to this conversation.
            if (!empty($data['reply_to_id'])) {

                $replyExists = $conversation->messages()
                    ->whereKey($data['reply_to_id'])
                    ->exists();

                if (!$replyExists) {
                    throw ValidationException::withMessages([
                        'reply_to_id' => [
                            'The selected message does not belong to this conversation.',
                        ],
                    ]);
                }
            }

            return $conversation->messages()->create([
                'sender_id' => $user->id,
                'body' => $data['body'],
                'type' => $data['type'] ?? 'text',
                'reply_to_id' => $data['reply_to_id'] ?? null,
            ]);
        });
    }

    /**
     * Find a conversation accessible to the user.
     */
    private function findConversationForUser(
        User $user,
        int $conversationId
    ): Conversation {

        return $user->conversations()
            ->where('conversations.id', $conversationId)
            ->firstOrFail();
    }

    /**
     * Edit an existing message.
     */
    public function update(
        User $user,
        int $conversationId,
        int $messageId,
        array $data
    ): Message {

        $message = $this->findMessageForUser(
            $user,
            $conversationId,
            $messageId
        );

        if ($message->sender_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You cannot edit another user\'s message.'
            );
        }

        $message->update([
            'body' => $data['body'],
            'edited_at' => now(),
        ]);

        return $message->load(['sender', 'replyTo.sender']);
    }

    /**
     * Delete an existing message.
     */
    public function delete(
        User $user,
        int $conversationId,
        int $messageId
    ): void {

        $message = $this->findMessageForUser(
            $user,
            $conversationId,
            $messageId
        );

        if ($message->sender_id !== $user->id) {
            throw new \Illuminate\Auth\Access\AuthorizationException(
                'You cannot delete another user\'s message.'
            );
        }

        $message->delete();
    }

    /**
     * Find a message inside a conversation accessible to the user.
     */
    private function findMessageForUser(
        User $user,
        int $conversationId,
        int $messageId
    ): Message {

        $conversation = $this->findConversationForUser(
            $user,
            $conversationId
        );

        return $conversation->messages()
            ->whereKey($messageId)
            ->firstOrFail();
    }
}
