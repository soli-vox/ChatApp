<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'conversation_id' => $this->conversation_id,

            'sender' => new UserResource(
                $this->whenLoaded('sender')
            ),

            'body' => $this->body,

            'type' => $this->type,

            'reply_to' => $this->whenLoaded(
                'replyTo',
                fn () => $this->replyTo ? [
                    'id' => $this->replyTo->id,
                    'body' => $this->replyTo->body,
                    'sender' => new UserResource(
                        $this->replyTo->sender
                    ),
                ] : null
            ),

            'edited_at' => $this->edited_at,

            'created_at' => $this->created_at,

            'updated_at' => $this->updated_at,
        ];
    }
}
