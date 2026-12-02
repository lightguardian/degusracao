<?php

namespace Tests\Feature;

use App\Models\Breed;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetTest extends TestCase
{
    use RefreshDatabase;

    public function test_wrong_breed(): void
    {
        $user = User::factory()->create();
        $cat = Species::factory()->create(['name' => 'Gato']);
        $dog = Species::factory()->create(['name' => 'Cachorro']);
        $poodle = Breed::factory()->create(['species_id' => $dog->id, 'name' => 'Poodle']);

        $response = $this->actingAs($user)->post(route('pets.store'), [
            'name' => 'Frajola',
            'species_id' => $cat->id,
            'breed_id' => $poodle->id,
        ]);

        $response->assertSessionHasErrors('breed_id');
        $this->assertDatabaseMissing('pets', ['name' => 'Mel']);
    }

    public function test_store(): void
    {
        $user = User::factory()->create();
        $dog = Species::factory()->create(['name' => 'Cachorro']);
        $poodle = Breed::factory()->create(['species_id' => $dog->id, 'name' => 'Poodle']);

        $response = $this->actingAs($user)->post(route('pets.store'), [
            'name' => 'Mel',
            'species_id' => $dog->id,
            'breed_id' => $poodle->id,
            'weight_g' => 4000,
            'height_cm' => 30,
            'neutered' => 1,
        ]);

        $response->assertRedirect(route('pets.index'));
        $this->assertDatabaseHas('pets', [
            'name' => 'Mel',
            'user_id' => $user->id,
            'breed_id' => $poodle->id,
            'weight_g' => 4000,
        ]);
    }
}
