<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'open_time',
        'close_time',
    ];

    public function foods()
    {
        return $this->hasMany(Food::class);
    }
}
