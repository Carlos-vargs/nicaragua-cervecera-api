<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'order_id' => Order::factory(),
            'subtotal' => $this->faker->randomFloat(2, 5, 400),
            'iva' => $this->faker->randomFloat(2, 1, 100),
            'total' => $this->faker->randomFloat(2, 10, 500),
            'status' => $this->faker->randomElement(['Pagado', 'Pendiente', 'Cancelado']),
            'notes' => $this->faker->sentence(),
        ];
    }
}
