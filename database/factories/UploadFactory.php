<?php

namespace Database\Factories;

use App\Models\Upload;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Upload::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'uploadable_id' => 1,
            'uploadable_type' => 'App\\Models\\User',
            'name' => $this->faker->word() . '.jpg',
            'type' => 'image/jpeg',
            'source' => $this->faker->imageUrl(),
            'size' => $this->faker->numberBetween(1000, 50000),
        ];
    }
}
