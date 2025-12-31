<?php

namespace Database\Seeders;

use App\Models\Shop;
use App\Models\Food;
use Illuminate\Database\Seeder;

class ShopSeeder extends Seeder
{
    public function run()
    {
        Shop::factory()
            ->count(5)
            ->create()
            ->each(function ($shop) {
                Food::factory()->count(3)->create([
                    'shop_id' => $shop->id
                ]);
            });
    }
}
