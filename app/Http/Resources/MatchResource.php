<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MatchResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user_a_id' => $this->user_a_id,
            'user_b_id' => $this->user_b_id,
            'created_at' => $this->created_at,
        ];
    }
}
