<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Enums\FoodType;
use App\Models\User;
use App\Models\Food;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        Food::factory(15)->create(['user_id' => User::first()->id]);
    }
}
