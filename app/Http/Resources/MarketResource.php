<?php

namespace App\Http\Resources;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MarketResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'created_at' => $this->created_at->format('Y/m/d - h:i:s A'),
            'reviews' => ReviewResource::collection($this->whenLoaded('reviews')),
            'products' => ProductResource::collection($this->whenLoaded('products')),
        ];
    }
}
