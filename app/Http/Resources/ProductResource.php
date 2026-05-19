<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'market_id' => $this->market_id,
            'description' => $this->description,
            'poster' => $this->poster,
            'quantity' => $this->quantity,
            'tag_id' => $this->tag_id,
            'created_at' => $this->created_at->format('Y/m/d - h:i:s A'),
            'tag' => new TagResource($this->whenLoaded('tag'))
        ];
    }
}
