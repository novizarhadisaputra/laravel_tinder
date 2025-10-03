<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SwipeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'to_user_id' => 'required|exists:users,id',
            'direction' => 'required|in:like,pass,super_like',
        ];
    }
}
