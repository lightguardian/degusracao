<?php

namespace Tests\Feature;

use App\Models\Food;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FoodTest extends TestCase
{
    use RefreshDatabase;

    public function test_store_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $photo = UploadedFile::fake()->create('racao.jpg', 100, 'image/jpeg');

        $response = $this->actingAs($user)->post(route('foods.store'), [
            'name' => 'Ração X',
            'type' => 'dry_food',
            'photo' => $photo,
        ]);

        $response->assertRedirect(route('foods.index'));
        Storage::disk('public')->assertExists('foods/' . $photo->hashName());
        $this->assertDatabaseHas('foods', ['name' => 'Ração X', 'photo_path' => $photo->hashName()]);
    }

    public function test_edit_forbidden(): void
    {
        $food = Food::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->get(route('foods.edit', $food));

        $response->assertForbidden();
    }
}
