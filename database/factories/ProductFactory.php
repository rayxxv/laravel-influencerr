<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;


class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => fake()->text(30),
            'description' => fake()->text(),
            'image' => fake()->imageUrl(),
            'price' => fake()->numberBetween(10, 100)
        ];
    }
}
