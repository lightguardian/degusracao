<?php

namespace Database\Factories;

use App\Models\Pet;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Species;
use App\Models\User;

/**
 * @extends Factory<Pet>
 */
class PetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->firstName(),
            'species_id' => Species::factory(),
            'weight_g' => fake()->numberBetween(500, 40000),
            'height_cm' => fake()->numberBetween(10, 80),
            'neutered' => fake()->boolean(),  
        ];
    }
}
