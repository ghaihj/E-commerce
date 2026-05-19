<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'market_id' => $this->market_id,
            'rating' => $this->rating,
            'comment' => $this->comment,
        ];
    }
}
