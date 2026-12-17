<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ConversationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'created_by' => $this->created_by,
            'participants' => $this->whenLoaded(
                'participants',
                fn() => $this->participants->map(fn($participant) => [
                    'id' => $participant->id,
                    'user' => new UserResource($participant->user),
                    'role' => $participant->role,
                    'joined_at' => $participant->joined_at,
                ])
            ),

            'messages_count' => $this->whenCounted('messages'),

            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
