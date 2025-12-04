<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ServiceCategory>
 */
class ServiceCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->word(),
            'description' => $this->faker->optional()->sentence(),
            'active' => $this->faker->boolean(),
            'icon' => $this->faker->optional()->word(),
            'color' => $this->faker->optional()->hexColor(),
            'image' => $this->faker->optional()->imageUrl(),
            'slug' => $this->faker->unique()->slug(),
        ];
    }
}
