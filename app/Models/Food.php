<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Shop;

class Food extends Model
{
    use HasFactory;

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
