<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Table;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'table_id' => Table::factory(),
            'user_id' => User::factory(),
            'status' => $this->faker->randomElement(['Pendiente', 'Completado', 'Cancelado']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
