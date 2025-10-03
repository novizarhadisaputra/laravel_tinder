<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReportRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'reported_id' => 'required|exists:users,id',
            'category' => 'sometimes|string',
            'details' => 'sometimes|string',
        ];
    }
}
