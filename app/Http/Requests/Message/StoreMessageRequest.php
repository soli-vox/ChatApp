<?php

namespace App\Http\Requests\Message;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'body' => [
                'required',
                'string',
                'max:10000',
            ],

            'type' => [
                'sometimes',
                'string',
                Rule::in(['text']),
            ],

            'reply_to_id' => [
                'nullable',
                'integer',
                'exists:messages,id',
            ],
        ];
    }
}
