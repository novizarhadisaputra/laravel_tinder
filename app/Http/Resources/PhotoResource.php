<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PhotoResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'url' => $this->when(isset($this->path), url('/storage/' . $this->path)),
            'media' => $this->when(isset($this->getUrl), $this->getUrl()),
            'order' => $this->order ?? null,
        ];
    }
}
