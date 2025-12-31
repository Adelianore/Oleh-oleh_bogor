<?php

namespace Database\Factories;

use App\Models\Food;
use Illuminate\Database\Eloquent\Factories\Factory;

class FoodFactory extends Factory
{
    protected $model = Food::class;

    public function definition()
    {
        $makananBogor = [
            'Lapis Talas Original',
            'Lapis Talas Keju',
            'Asinan Buah',
            'Asinan Sayur',
            'Roti Unyil Coklat',
            'Roti Unyil Keju',
            'Bolu Talas Pandan',
            'Bolu Talas Coklat',
        ];

        return [
            'name' => $this->faker->randomElement($makananBogor),
            'is_best_seller' => $this->faker->boolean(30),
        ];
    }
}
