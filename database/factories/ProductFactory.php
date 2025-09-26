<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word,
            'deskripsi' => $this->faker->paragraph,
            'price' => $this->faker->numberBetween(10000, 1000000),
            'image' => 'images/' . $this->faker->image('public/images', 640, 480, null, false),
        ];
    }
}
