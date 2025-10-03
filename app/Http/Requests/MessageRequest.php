<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MessageRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'match_id' => 'required|exists:user_matches,id',
            'to_user_id' => 'required|exists:users,id',
            'body' => 'required|string',
        ];
    }
}
