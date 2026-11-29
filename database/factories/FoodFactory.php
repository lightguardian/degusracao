<?php

namespace Database\Factories;

use App\Models\Food;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\FoodType;
use App\Models\User;

/**
 * @extends Factory<Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        $type = fake()->randomElement(FoodType::cases());

        return [
            'user_id' => User::factory(),
            'name' => __('food_type.' . $type->value) . ' ' . fake()->lastName(),
            'brand' => fake()->company(),
            'type' => $type,
        ];
    }
}
