<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Variant;
use Illuminate\Database\Eloquent\Factories\Factory;

class VariantFactory extends Factory
{
	protected $model = Variant::class;

	public function definition(): array
	{
		// this is to ensure discount_value is always less than price
		$price = $this->faker->randomFloat(2, 10, 100);
		return [
			'name' => $this->faker->word(),
			'price_modifier' => $price,
			'currency' => $this->faker->randomElement(['NIO', 'USD']),
		];
	}
}
