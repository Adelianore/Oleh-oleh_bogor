<?php

namespace Database\Factories;

use App\Models\Shop;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShopFactory extends Factory
{
    protected $model = Shop::class;

    public function definition()
    {
        $tokoBogor = [
            'Toko Lapis Talas Sangkuriang',
            'Toko Lapis Talas Bogor',
            'Asinan Gedung Dalam',
            'Asinan Sedap Gedung Dalam',
            'Pia Apple Pie Bogor',
            'Roti Unyil Venus',
            'Talas Kukus Bogor',
            'Bolu Talas Bogor',
            'Cimory Riverside Store',
            'Pusat Oleh-Oleh Bogor Pajajaran',
        ];

        $alamatBogor = [
            'Jl. Raya Pajajaran No.20, Kota Bogor',
            'Jl. Siliwangi No.27, Kota Bogor',
            'Jl. Surya Kencana No.193, Kota Bogor',
            'Jl. Ahmad Yani No.35, Kota Bogor',
            'Jl. Veteran No.5, Kota Bogor',
            'Jl. Raya Tajur No.23, Kota Bogor',
            'Jl. Dramaga Raya No.45, Kota Bogor',
            'Jl. Sholeh Iskandar No.8, Kota Bogor',
        ];

        return [
            'name' => $this->faker->randomElement($tokoBogor),
            'address' => $this->faker->randomElement($alamatBogor),
            'open_time' => $this->faker->randomElement(['07:00', '08:00', '09:00']),
            'close_time' => $this->faker->randomElement(['19:00', '20:00', '21:00']),
        ];
    }
}
