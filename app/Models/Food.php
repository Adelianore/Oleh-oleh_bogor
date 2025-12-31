<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    protected $fillable = [
        'shop_id',
        'name',
        'is_best_seller'
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
