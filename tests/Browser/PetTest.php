<?php

namespace Tests\Browser;

use App\Models\Breed;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTruncation;
use Laravel\Dusk\Browser;
use Tests\DuskTestCase;

class PetTest extends DuskTestCase
{
    use DatabaseTruncation;

    public function test_store_message(): void
    {
        $user = User::factory()->create();
        $dog = Species::factory()->create(['name' => 'Cachorro']);
        $poodle = Breed::factory()->create(['species_id' => $dog->id, 'name' => 'Poodle']);

        /**
         * 
         * 
         */
        $this->browse(function (Browser $browser) use ($user, $dog, $poodle) {
            $browser->loginAs($user)
                ->visit('/meus-pets/cadastrar?species=' . $dog->id)
                ->type('name', 'Mel')
                ->select('breed_id', $poodle->id)
                ->type('weight_g', 2)
                ->type('height_cm', 30)
                ->press('Cadastrar')
                ->waitForText('Pet cadastrado.')
                ->assertPathIs('/meus-pets');
        });
    }
}
