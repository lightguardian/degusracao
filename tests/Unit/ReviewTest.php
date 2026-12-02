<?php

namespace Tests\Unit;

use App\Models\Pet;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_pet(): void
    {
        $pet = Pet::factory()->create();
        Review::factory()->count(2)->create(['pet_id' => $pet->id]);

        $pet->delete();

        $this->assertSame(0, Review::count());
    }
}
