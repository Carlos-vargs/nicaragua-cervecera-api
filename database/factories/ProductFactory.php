<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
	protected $model = Product::class;

	public function definition(): array
	{
		// this is to ensure discount_value is always less than price
		$price = $this->faker->randomFloat(2, 10, 100);
		return [
			'name' => $this->faker->word(),
			'description' => $this->faker->sentence(),
			'price' => $price,
			'stock' => $this->faker->randomFloat(2, 0, 500),
			'type' => $this->faker->randomElement(['rubia', 'negra', 'roja', 'artesanal']),
			'discount_type' => $this->faker->randomElement(['percentage', 'fixed']),
			'discount_value' => $this->faker->randomFloat(2, 0, $price - 0.01),
			'currency' => $this->faker->randomElement(['NIO', 'USD']),
		];
	}
}
