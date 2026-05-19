<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'description', 'poster', 'price', 'quantity', 'tag_id' , 'market_id'];

    public function tag()
    {
        return $this->belongsTo(Tag::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_product');
    }

    public function market()
    {
        return $this->belongsTo(Market::class);
    }
}
