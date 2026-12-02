<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\Pet;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_store(): void
    {
        $user = User::factory()->create();
        $firstPet = Pet::factory()->create(['user_id' => $user->id]);
        $secondPet = Pet::factory()->create(['user_id' => $user->id]);
        $food = Food::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store'), [
            'food_id' => $food->id,
            'pet_ids' => [$firstPet->id, $secondPet->id],
            'stars' => 4,
            'price' => '12,32',
        ]);

        $response->assertRedirect(route('reviews.index'));
        $this->assertDatabaseHas('reviews', ['pet_id' => $firstPet->id, 'food_id' => $food->id, 'stars' => 4, 'price' => 1232]);
        $this->assertDatabaseHas('reviews', ['pet_id' => $secondPet->id, 'food_id' => $food->id, 'stars' => 4, 'price' => 1232]);
    }

    public function test_update(): void
    {
        $user = User::factory()->create();
        $pet = Pet::factory()->create(['user_id' => $user->id]);
        $review = Review::factory()->create(['pet_id' => $pet->id, 'stars' => 2]);

        $response = $this->actingAs($user)->put(route('reviews.update', $review), [
            'stars' => 5,
            'price' => '15,5',
        ]);

        $response->assertRedirect(route('reviews.index'));
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'stars' => 5, 'price' => 1550]);
    }

    public function test_wrong_price(): void
    {
        $user = User::factory()->create();
        $pet = Pet::factory()->create(['user_id' => $user->id]);
        $food = Food::factory()->create();

        $response = $this->actingAs($user)->post(route('reviews.store'), [
            'food_id' => $food->id,
            'pet_ids' => [$pet->id],
            'stars' => 4,
            'price' => '1,2000',
        ]);

        $response->assertSessionHasErrors('price');
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_edit_price(): void
    {
        $user = User::factory()->create();
        $pet = Pet::factory()->create(['user_id' => $user->id]);
        $review = Review::factory()->create(['pet_id' => $pet->id, 'price' => 1232]);

        $response = $this->actingAs($user)->get(route('reviews.edit', $review));

        $response->assertSee('value="12,32"', false);
    }
}
