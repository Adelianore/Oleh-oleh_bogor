<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = [
        'name',
        'address',
        'open_time',
        'close_time'
    ];

    public function foods()
    {
        return $this->hasMany(Food::class);
    }
}
