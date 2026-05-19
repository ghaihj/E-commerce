<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['market_id', 'rating', 'comment'];

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
}
