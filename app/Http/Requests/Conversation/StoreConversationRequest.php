<?php

namespace App\Http\Requests\Conversation;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreConversationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $participantRules = [
            'required',
            'array',
            $this->input('type') === 'direct' ? 'size:1' : 'min:1',
        ];

        return [
            'type' => [
                'required',
                'string',
                Rule::in(['direct', 'group']),
            ],

            'name' => [
                Rule::requiredIf($this->input('type') === 'group'),
                'nullable',
                'string',
                'max:255',
            ],

            'participant_ids' => $participantRules,

            'participant_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
                Rule::notIn([$this->user()->id]),
            ],
        ];
    }
}
