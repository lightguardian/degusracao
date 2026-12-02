<?php

namespace Database\Seeders;

use App\Models\Food;
use App\Models\Pet;
use App\Models\Review;
use App\Models\Species;
use App\Models\User;
use Illuminate\Database\Seeder;

class PetsSeeder extends Seeder
{
    public function run(): void
    {
        User::factory(5)->create();

        $species = Species::all();
        $foods = Food::all();

        foreach (User::all() as $tutor) {
            $pet = Pet::factory()->create([
                'user_id' => $tutor->id,
                'species_id' => $species->random()->id,
            ]);

            foreach ($foods->random(3) as $food) {
                Review::factory()->create([
                    'pet_id' => $pet->id,
                    'food_id' => $food->id,
                ]);
            }
        }
    }
}