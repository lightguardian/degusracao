<?php

namespace Database\Factories;

use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Food;
use App\Models\Pet;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'pet_id' => Pet::factory(),
            'food_id' => Food::factory(),
            'stars' => fake()->numberBetween(1, 5),
            'price' => fake()->numberBetween(100, 30000), 
            'note' => fake()->sentence(),
        ];
    }
}
